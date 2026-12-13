@extends('layouts.app')

@section('title', 'Dispense Medicine')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Dispense: {{ $medicine->name }}</h2>
    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Back to Inventory</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-box-arrow-up"></i> Dispense Medicine
            </div>
            <div class="card-body">
                
                <div class="alert alert-info">
                    <strong>Available Stock:</strong> {{ $batch->ending_stock }} {{ $batch->unit }} <br>
                    <strong>Lot No:</strong> {{ $batch->lot_no }} <br>
                    <strong>Expiry:</strong> {{ $batch->expiry_date }}
                </div>

                <form action="{{ route('inventory.dispense.store', $batch) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Quantity to Dispense <span class="text-danger">*</span></label>
                        <input type="number" name="qty_to_dispense" class="form-control form-control-lg" 
                               required min="1" max="{{ $batch->ending_stock }}" placeholder="e.g. 2">
                        <small class="text-muted">Enter the number of {{ $batch->unit }} given to the patient.</small>
                    </div>

                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Confirm dispensing this medicine?');">
                        <i class="bi bi-check-circle"></i> Confirm Dispense
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection