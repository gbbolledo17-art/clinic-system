@extends('layouts.app')

@section('title', 'Medicine Inventory')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title">Medicine Inventory</h2>
    <div>
        <form method="GET" class="d-inline-block me-2">
            <input type="month" name="month" value="{{ $month }}" class="form-control" onchange="this.form.submit()">
        </form>
        
        <a href="{{ route('inventory.create') }}" class="btn btn-success me-2">
            <i class="bi bi-plus-circle"></i> Add Medicine
        </a>
        
        <a href="{{ route('inventory.print', ['month' => $month]) }}" target="_blank" class="btn btn-secondary">
            <i class="bi bi-printer"></i> Print Report
        </a>
    </div>
</div>

<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-bordered table-sm mb-0 align-middle" style="font-size: 0.85rem;">
        <thead class="table-light text-center">
            <tr>
                <th rowspan="2" style="width: 10%;">Therapeutic Class</th>
                <th rowspan="2" style="width: 3%;">NO.</th>
                <th rowspan="2" style="width: 20%;">Name of Medicines/ Supply</th>
                <th rowspan="2" style="width: 8%;">Balance of Last Month</th>
                <th colspan="3">Medicines Purchased and Received</th>
                <th rowspan="2" style="width: 8%;">Expiry Date</th>
                <th rowspan="2" style="width: 8%;">Lot. No.</th>
                <th rowspan="2" style="width: 5%;">Unit</th>
                <th rowspan="2" style="width: 8%;">Beginning Stocks</th>
                <th rowspan="2" style="width: 8%;">Qty. Dispensed</th>
                <th rowspan="2" style="width: 8%;">Qty. Expired</th>
                <th rowspan="2" style="width: 8%;">Ending Stock</th>
                <th rowspan="2" style="width: 12%;">Batch Actions</th>
                <th rowspan="2" style="width: 10%;">Medicine Action</th>
            </tr>
            <tr>
                <th style="width: 6%;">Date Received</th>
                <th style="width: 6%;">Qty in Invoice</th>
                <th style="width: 6%;">Actual Qty Received</th>
            </tr>
        </thead>
        <tbody>
            @php $count = 1; @endphp
            @forelse($medicines as $med)
                @forelse($med->batches as $batch)
                    <tr>
                        @if($loop->first)
                            <td rowspan="{{ $med->batches->count() }}" class="text-center">{{ $med->therapeutic_class }}</td>
                            <td rowspan="{{ $med->batches->count() }}" class="text-center">{{ $count++ }}</td>
                            <td rowspan="{{ $med->batches->count() }}"><strong>{{ $med->name }}</strong></td>
                        @endif
                        
                        {{-- If it's the first batch, use the Carry-Over Balance. If it's a subsequent batch, use its own beginning stock. --}}
                        @php
                            $displayBeginning = $loop->first ? $med->carry_over_balance : $batch->beginning_stock;
                        @endphp
                        
                        <td class="text-center">{{ $displayBeginning }}</td>
                        <td class="text-center">{{ $batch->date_purchase_received ? \Carbon\Carbon::parse($batch->date_purchase_received)->format('m/d/Y') : '-' }}</td>
                        <td class="text-center">{{ $batch->qty_invoice_receipt }}</td>
                        <td class="text-center">{{ $batch->received }}</td>
                        <td class="text-center">{{ $batch->expiry_date }}</td>
                        <td class="text-center">{{ $batch->lot_no }}</td>
                        <td class="text-center">{{ $batch->unit ?? $med->unit }}</td>
                        
                        {{-- Beginning Stocks (Carry-over + Received) --}}
                        <td class="text-center">{{ $displayBeginning + $batch->received }}</td>
                        
                        <td class="text-center">{{ $batch->dispensed }}</td>
                        <td class="text-center">{{ $batch->expired }}</td>
                        
                        {{-- Ending Stock (Beginning - Dispensed - Expired) --}}
                        <td class="text-center font-weight-bold">{{ $displayBeginning + $batch->received - $batch->dispensed - $batch->expired }}</td>
                        
                        {{-- Actions for EACH batch --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('inventory.dispense', $batch) }}" class="btn btn-sm btn-success" title="Dispense Medicine">
                                    <i class="bi bi-box-arrow-up"></i> Dispense
                                </a>
                                <a href="{{ route('inventory.batch.edit', $batch) }}" class="btn btn-sm btn-warning text-white" title="Edit Batch">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="{{ route('inventory.batch.create', $med) }}" class="btn btn-sm btn-primary" title="Add New Batch">
                                    + Stock
                                </a>
                                <form action="{{ route('inventory.batch.destroy', $batch) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this batch?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete Batch">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>

                        {{-- Delete Entire Medicine Button --}}
                        @if($loop->first)
                            <td rowspan="{{ $med->batches->count() }}" class="text-center">
                                <form action="{{ route('inventory.destroy', $med) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING: Delete this ENTIRE medicine and ALL batches?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger w-100" title="Delete Entire Medicine">
                                        <i class="bi bi-trash"></i> Delete Medicine
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td class="text-center">{{ $med->therapeutic_class }}</td>
                        <td class="text-center">{{ $count++ }}</td>
                        <td><strong>{{ $med->name }}</strong></td>
                        <td class="text-center">{{ $med->carry_over_balance }}</td> {{-- Show carry over even if no batches this month --}}
                        <td colspan="9" class="text-center text-muted fst-italic">No stock batches recorded yet.</td>
                        <td class="text-center">{{ $med->unit }}</td>
                        <td class="text-center">
                            <a href="{{ route('inventory.batch.create', $med) }}" class="btn btn-sm btn-primary">
                                + Stock
                            </a>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('inventory.destroy', $med) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING: Delete this ENTIRE medicine?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100" title="Delete Entire Medicine">
                                    <i class="bi bi-trash"></i> Delete Medicine
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforelse
            @empty
                <tr>
                    <td colspan="15" class="text-center py-4 text-muted">No medicines in inventory. Click "Add Medicine" to start.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection