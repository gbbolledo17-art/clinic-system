@extends('layouts.app')

@section('title', 'Manage ' . ucfirst($type) . 's')

@section('content')

<div class="page-header">
    <h2 class="page-title">
        <i class="bi bi-{{ $type === 'student' ? 'people' : 'person-badge' }} me-2"></i>
        Manage {{ ucfirst($type) }}s
    </h2>
    <div>
        <a href="{{ route('patients.import.form', ['type' => $type]) }}" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-arrow-up"></i> Bulk Import
        </a>
        <a href="{{ route('patients.create', ['type' => $type]) }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add {{ ucfirst($type) }}
        </a>
    </div>
</div>

{{-- Type toggle --}}
<div class="text-center mb-4">
    <div class="btn-group" role="group">
        <a href="{{ route('patients.manage', ['type' => 'student']) }}"
           class="btn {{ $type === 'student' ? 'btn-success' : 'btn-outline-success' }}">
            <i class="bi bi-person me-1"></i> Students
        </a>
        <a href="{{ route('patients.manage', ['type' => 'employee']) }}"
           class="btn {{ $type === 'employee' ? 'btn-success' : 'btn-outline-success' }}">
            <i class="bi bi-person-badge me-1"></i> Employees
        </a>
    </div>
</div>

{{-- Search --}}
<form class="search-bar">
    <div class="row g-2 align-items-center">
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                   placeholder="🔍 Search name or ID...">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
        </div>
        @if($search)
            <div class="col-auto">
                <a href="{{ route('patients.manage', ['type' => $type]) }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Clear
                </a>
            </div>
        @endif
    </div>
</form>

{{-- Results count --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <small class="text-muted">
        Showing <strong>{{ $patients->firstItem() ?? 0 }}</strong>–<strong>{{ $patients->lastItem() ?? 0 }}</strong>
        of <strong>{{ $patients->total() }}</strong> {{ $type }}s
        @if($search)
            matching "<em>{{ $search }}</em>"
        @endif
    </small>
</div>

{{-- Table --}}
<div class="table-responsive">
    <table class="table">
        <thead class="table-light">
            <tr>
                <th>{{ $type === 'student' ? 'Student ID' : 'Employee ID' }}</th>
                <th>Name</th>
                <th>Sex</th>
                <th>{{ $type === 'student' ? 'Program' : 'Work Status' }}</th>
                <th>{{ $type === 'student' ? 'Year' : 'Department' }}</th>
                <th>Email</th>
                <th>Date Added</th>
                {{-- NEW: Actions Column Header --}}
                <th class="text-center" style="width: 150px;">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($patients as $p)
            <tr>
                <td><span class="badge-soft-green">{{ $p->unique_id }}</span></td>
                <td><strong>{{ $p->full_name }}</strong></td>
                <td>
                    @if($p->sex)
                        <span class="badge-soft-{{ strtolower($p->sex) === 'female' ? 'green' : 'gray' }}">
                            {{ ucfirst($p->sex) }}
                        </span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>{{ $type === 'student' ? ($p->program ?? '—') : ($p->work_status ?? '—') }}</td>
                <td>{{ $type === 'student' ? ($p->year ?? '—') : ($p->department ?? '—') }}</td>
                <td>
                    @if($p->email)
                        <small class="text-muted">{{ $p->email }}</small>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    <small class="text-muted">
                        {{ $p->created_at ? $p->created_at->format('M d, Y') : '—' }}
                    </small>
                </td>
                
                {{-- NEW: Action Buttons --}}
                <td class="text-center">
                    <div class="d-flex justify-content-center gap-1">
                        
                        {{-- View Button --}}
                        <a href="{{ route('patients.show', $p->id) }}" 
                           class="btn btn-sm btn-info" 
                           title="View Details">
                            <i class="bi bi-eye"></i>
                        </a>

                        {{-- Edit Button --}}
                        <a href="{{ route('patients.edit', $p->id) }}" 
                           class="btn btn-sm btn-warning" 
                           title="Edit Record">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- Delete Button (Form needed for security) --}}
                        <form action="{{ route('patients.destroy', $p->id) }}" 
                              method="POST" 
                              class="d-inline delete-form"
                              onsubmit="return confirm('Are you sure you want to delete this {{ $type }}? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Delete Record">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center py-5 text-muted"> {{-- UPDATED colspan to 8 --}}
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.35;"></i>
                    <p class="mt-3 mb-1"><strong>No {{ $type }}s yet.</strong></p>
                    <p class="mb-0 small">
                        Click <strong>Add {{ ucfirst($type) }}</strong> to create one, or
                        <strong>Bulk Import</strong> a CSV file.
                    </p>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-3 d-flex justify-content-between align-items-center">
    <div>
        {{ $patients->appends(['type' => $type, 'search' => $search])->links() }}
    </div>
    <small class="text-muted">
        Page {{ $patients->currentPage() }} of {{ $patients->lastPage() }}
    </small>
</div>

@endsection