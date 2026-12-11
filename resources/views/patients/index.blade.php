@extends('layouts.app')

@section('title', ucfirst($type) . ' Records')

@section('content')

<div class="page-header">
    <h2 class="page-title">
        <i class="bi bi-{{ $type === 'student' ? 'people' : 'person-badge' }} me-2"></i>
        {{ ucfirst($type) }} Records
    </h2>
</div>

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
                <a href="{{ route('medical-records.index', ['type' => $type]) }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Clear
                </a>
            </div>
        @endif
    </div>
</form>

<div class="table-responsive">
    <table class="table">
        <thead class="table-light">
            <tr>
                <th>{{ $type === 'student' ? 'Student ID' : 'Employee ID' }}</th>
                <th>Name</th>
                <th>Sex</th>
                <th>{{ $type === 'student' ? 'Program' : 'Work Status' }}</th>
                <th>{{ $type === 'student' ? 'Year' : 'Department' }}</th>
                <th class="text-center">Records</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($patients as $p)
            <tr>
                <td><span class="badge-soft-orange">{{ $p->unique_id }}</span></td>
                <td><strong>{{ $p->full_name }}</strong></td>
                <td>{{ $p->sex ? ucfirst($p->sex) : '—' }}</td>
                <td>{{ $type === 'student' ? ($p->program ?? '—') : ($p->work_status ?? '—') }}</td>
                <td>{{ $type === 'student' ? ($p->year ?? '—') : ($p->department ?? '—') }}</td>
                <td class="text-center">
                    <span class="badge-soft-green">{{ $p->medicalRecords()->count() }}</span>
                </td>
                <td>
                    <a href="{{ route('patients.show', $p) }}" class="btn btn-sm btn-info" title="View Patient File">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('records.create', $p) }}" class="btn btn-sm btn-success" title="Encode Medical Record">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="{{ route('records.blank', $p) }}" class="btn btn-sm btn-secondary" target="_blank" title="Print Blank Form">
                        <i class="bi bi-file-earmark"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size: 2.5rem; opacity: 0.4;"></i>
                    <p class="mt-2 mb-1"><strong>No {{ $type }}s found.</strong></p>
                    <p class="mb-0 small">
                        Add {{ $type }}s from
                        <a href="{{ route('patients.manage', ['type' => $type]) }}">Management → Manage {{ ucfirst($type) }}s</a>.
                    </p>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $patients->links() }}</div>

@endsection