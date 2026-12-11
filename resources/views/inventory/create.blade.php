@extends('layouts.app')

@section('title', 'Add Medicine')

@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Add New Medicine</h2>
    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Back to Inventory</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('inventory.store') }}" method="POST">
            @csrf
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name of Medicine / Supply <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Paracetamol 500mg">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Therapeutic Class</label>
                    <input type="text" name="therapeutic_class" class="form-control" placeholder="e.g. Antacid, Antibacterial">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Unit <span class="text-danger">*</span></label>
                    <select name="unit" class="form-select" required>
                        <option value="">Select Unit...</option>
                        <option value="Tablet">Tablet</option>
                        <option value="Capsule">Capsule</option>
                        <option value="Bottle">Bottle</option>
                        <option value="Ointment">Ointment</option>
                        <option value="Ampoule">Ampoule</option>
                        <option value="Strip">Strip</option>
                        <option value="Piece">Piece</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success">Save Medicine</button>
            </div>
        </form>
    </div>
</div>
@endsection