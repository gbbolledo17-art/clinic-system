@extends('layouts.app')

@section('title', 'Edit Stock Batch')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Edit Stock Balance: {{ $medicine->name }}</h2>
    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Back to Inventory</a>
</div>

<div class="alert alert-warning">
    <i class="bi bi-lock-fill"></i> <strong>Locked:</strong> The physical stock details (Lot No, Expiry, Received Quantities) cannot be changed once created. You can only adjust the Starting Balance or Unit.
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('inventory.batch.update', $batch) }}" method="POST">
            @csrf
            @method('PUT')
            
            <h5 class="mb-3 text-success border-bottom pb-2">Stocks & Purchases (Read-Only)</h5>
            
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Date Purchase Received</label>
                    <input type="date" class="form-control bg-light" value="{{ $batch->date_purchase_received }}" readonly>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Qty. Stated in Invoice</label>
                    <input type="number" class="form-control bg-light" value="{{ $batch->qty_invoice_receipt }}" readonly>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Actual Quantity Received</label>
                    <input type="number" class="form-control bg-light" value="{{ $batch->received }}" readonly>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Expiry Date</label>
                    <input type="text" class="form-control bg-light" value="{{ $batch->expiry_date }}" readonly>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Lot. No.</label>
                    <input type="text" class="form-control bg-light" value="{{ $batch->lot_no }}" readonly>
                </div>
            </div>

            <h5 class="mb-3 mt-4 text-success border-bottom pb-2">Editable Fields</h5>
            
            <div class="row g-3">
                {{-- Balance of Last Month (a) is editable --}}
                <div class="col-md-4">
                    <label class="form-label">Balance of Last Month <span class="text-danger">*</span></label>
                    <input type="number" name="beginning_stock" class="form-control" required min="0" value="{{ old('beginning_stock', $batch->beginning_stock) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Unit</label>
                    <input type="text" name="unit" class="form-control" value="{{ old('unit', $batch->unit ?? $medicine->unit) }}">
                </div>
            </div>

            <div class="mt-4 border-top pt-3 text-end">
                <button type="submit" class="btn btn-warning text-white">
                    <i class="bi bi-pencil-square"></i> Update Balance
                </button>
            </div>
        </form>
    </div>
</div>
@endsection