@extends('layouts.app')

@section('title', 'Add Stock Batch')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Add Stock: {{ $medicine->name }}</h2>
    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Back to Inventory</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('inventory.batch.store', $medicine) }}" method="POST">
            @csrf
            
            <h5 class="mb-3 text-success border-bottom pb-2">Stocks & Purchases</h5>
            
            <div class="row g-3 mb-4">
                {{-- NEW: Date Received for Rollover Logic --}}
                <div class="col-md-4">
                    <label class="form-label">Month of Stock (Date Received) <span class="text-danger">*</span></label>
                    <input type="date" name="date_received" class="form-control" required value="{{ date('Y-m-d') }}">
                    <small class="text-muted">This dictates which month this stock belongs to.</small>
                </div>

                {{-- Date Purchase Received --}}
                <div class="col-md-4">
                    <label class="form-label">Date Purchase Received</label>
                    <input type="date" name="date_purchase_received" class="form-control">
                </div>

                {{-- Balance of Last Month (a) --}}
                <div class="col-md-4">
                    <label class="form-label">Balance of Last Month</label>
                    <input type="number" name="beginning_stock" class="form-control" min="0" placeholder="e.g. 100">
                </div>

                {{-- Qty Stated in Invoice (b) --}}
                <div class="col-md-6">
                    <label class="form-label">Qty. Stated in Invoice</label>
                    <input type="number" name="qty_invoice_receipt" class="form-control" min="0" placeholder="e.g. 50">
                </div>

                {{-- Actual Quantity Received (c) --}}
                <div class="col-md-6">
                    <label class="form-label">Actual Quantity Received</label>
                    <input type="number" name="received" class="form-control" min="0" placeholder="e.g. 50">
                </div>
            </div>

            <h5 class="mb-3 text-success border-bottom pb-2">Batch Details</h5>

            <div class="row g-3">
                {{-- Expiry Date --}}
                <div class="col-md-4">
                    <label class="form-label">Expiry Date</label>
                    <input type="text" name="expiry_date" class="form-control" placeholder="e.g. 10-2027">
                </div>
                
                {{-- Lot No --}}
                <div class="col-md-4">
                    <label class="form-label">Lot. No.</label>
                    <input type="text" name="lot_no" class="form-control" placeholder="e.g. 264322">
                </div>

                {{-- Unit --}}
                <div class="col-md-4">
                    <label class="form-label">Unit</label>
                    <input type="text" name="unit" class="form-control" value="{{ $medicine->unit }}" placeholder="e.g. Capsule">
                </div>
            </div>

            <div class="mt-4 border-top pt-3 text-end">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Save Stock Record
                </button>
            </div>
        </form>
    </div>
</div>
@endsection