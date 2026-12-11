<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\InventoryBatch;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InventoryController extends Controller
{
        public function index(Request $request)
    {
        // Default to current month
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $currentMonthStart = Carbon::parse($month . '-01')->startOfMonth();

        // Get all medicines with ALL their batches
        $medicines = Medicine::with(['batches' => function($query) {
            $query->orderBy('date_received', 'asc');
        }])->orderBy('therapeutic_class')->get();

        // Loop through each medicine and calculate the rollover
        foreach ($medicines as $med) {
            $running_balance = 0;
            
            foreach ($med->batches as $batch) {
                // Check if this batch belongs to the selected month or before
                $batchDate = $batch->date_received ? Carbon::parse($batch->date_received) : Carbon::parse($batch->created_at);

                if ($batchDate->format('Y-m') === $month) {
                    // If it's the selected month, the "Beginning Stock" is the running balance
                    $batch->calculated_beginning = $running_balance;
                    
                    // Add current month's received stock
                    $batch->calculated_beginning += $batch->received;
                    
                    // Calculate Ending Stock
                    $batch->calculated_ending = $batch->calculated_beginning - $batch->dispensed - $batch->expired;
                    
                    // Update the running balance for the NEXT batch (or next month)
                    $running_balance = $batch->calculated_ending;
                } 
                elseif ($batchDate->lt($currentMonthStart)) {
                    // If it's from a PREVIOUS month, just calculate its ending and carry it over
                    $prev_ending = $batch->beginning_stock + $batch->received - $batch->dispensed - $batch->expired;
                    $running_balance += $prev_ending; 
                }
            }
        }

        return view('inventory.index', compact('medicines', 'month'));
    }

    public function print(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $medicines = Medicine::with('batches')->orderBy('therapeutic_class')->get();

        return view('inventory.print', compact('medicines', 'month'));
    }
        /**
     * Show form to add a new medicine.
     */
    public function create()
    {
        return view('inventory.create');
    }

    /**
     * Save the new medicine.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'therapeutic_class' => 'nullable|string|max:255',
            'unit' => 'required|string|max:50',
        ]);

        Medicine::create($request->all());

        return redirect()->route('inventory.index')->with('success', 'Medicine added successfully. You can now add stock/batches.');
    }

    /**
     * Show form to add a batch (stock) to an existing medicine.
     */
    public function createBatch(Medicine $medicine)
    {
        return view('inventory.create-batch', compact('medicine'));
    }

    /**
     * Save the new batch.
     */
            public function storeBatch(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'date_purchase_received' => 'nullable|date',
            'date_received' => 'required|date', // <-- ADDED
            'qty_invoice_receipt' => 'nullable|integer|min:0',
            'received' => 'nullable|integer|min:0',
            'beginning_stock' => 'required|integer|min:0',
            'lot_no' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|string|max:50',
            'unit' => 'nullable|string|max:50',
        ]);

        $validated['total_discrepancy'] = ($validated['qty_invoice_receipt'] ?? 0) - ($validated['received'] ?? 0);
        $validated['dispensed'] = 0;
        $validated['expired'] = 0;
        
        $beginning_stocks = $validated['beginning_stock'] + ($validated['received'] ?? 0);
        $validated['ending_stock'] = $beginning_stocks - $validated['dispensed'] - $validated['expired'];

        $medicine->batches()->create($validated);

        return redirect()->route('inventory.index')->with('success', 'Stock batch added successfully.');
    }
        /**
     * Show the form for editing a specific stock batch.
     */
    public function editBatch(InventoryBatch $batch)
    {
        // Load the medicine relationship so we can display its name in the form
        $batch->load('medicine');
        $medicine = $batch->medicine;

        return view('inventory.edit-batch', compact('batch', 'medicine'));
    }

    /**
     * Update the specific stock batch in storage.
     */
        public function updateBatch(Request $request, InventoryBatch $batch)
    {
        // 1. Only validate the fields we ALLOW to be edited
        $validated = $request->validate([
            'beginning_stock' => 'nullable|integer|min:0',
            'unit' => 'nullable|string|max:50',
        ]);

        $beginning = $validated['beginning_stock'] ?? 0;
        
        // 2. Recalculate the Math based on the existing locked values
        $received = $batch->received;
        $qtyInvoice = $batch->qty_invoice_receipt;
        
        $validated['total_discrepancy'] = $qtyInvoice - $received;
        $beginning_stocks = $beginning + $received;
        
        $validated['ending_stock'] = $beginning_stocks - $batch->dispensed - $batch->expired;

        // 3. Update only the allowed fields
        $batch->update([
            'beginning_stock' => $beginning,
            'unit' => $validated['unit'] ?? $batch->unit,
            'total_discrepancy' => $validated['total_discrepancy'],
            'ending_stock' => $validated['ending_stock'],
        ]);

        return redirect()->route('inventory.index')->with('success', 'Stock balance updated successfully. Physical stock details remain locked.');
    }
        /**
     * Remove the specified stock batch from storage.
     */
    public function destroyBatch(InventoryBatch $batch)
    {
        $batch->delete();

        return redirect()->route('inventory.index')->with('success', 'Stock batch deleted successfully.');
    }
        /**
     * Delete an entire medicine and all its associated batches.
     */
    public function destroyMedicine(Medicine $medicine)
    {
        // Because of onDelete('cascade') in the migration, 
        // deleting the medicine will automatically delete all its batches!
        $medicine->delete();

        return redirect()->route('inventory.index')->with('success', 'Medicine and all its stock records deleted successfully.');
    }
        /**
     * Show the form to dispense medicine from a specific batch.
     */
    public function dispense(InventoryBatch $batch)
    {
        $batch->load('medicine');
        $medicine = $batch->medicine;
        
        return view('inventory.dispense', compact('batch', 'medicine'));
    }

    /**
     * Process the dispense and update the stock.
     */
    public function storeDispense(Request $request, InventoryBatch $batch)
    {
        $request->validate([
            'qty_to_dispense' => 'required|integer|min:1|max:' . $batch->ending_stock,
        ]);

        $qty = $request->input('qty_to_dispense');

        // 1. Add to the total dispensed for this batch
        $batch->dispensed += $qty;

        // 2. Recalculate the ending stock (k = g - h - i - j)
        $beginning_stocks = $batch->beginning_stock + $batch->received;
        $batch->ending_stock = $beginning_stocks - $batch->dispensed - $batch->expired;

        $batch->save();

        return redirect()->route('inventory.index')->with('success', "Successfully dispensed {$qty} units. Stock updated.");
    }
}