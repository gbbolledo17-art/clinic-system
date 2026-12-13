@extends('layouts.app')

@section('title', 'Export / Print ' . ucfirst($type) . ' Logbook')

@section('content')

<div class="page-header">
    <h2 class="page-title">Export / Print {{ ucfirst($type) }} Logbook</h2>
    <a href="{{ route('logbooks.index', ['type' => $type, 'search' => $search]) }}"
       class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-header bg-primary">
                <i class="bi bi-sliders me-2"></i> Select Range & Action
            </div>
            <div class="card-body">

                @if($search)
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-funnel me-1"></i>
                        Currently filtering by search: <strong>"{{ $search }}"</strong>
                    </div>
                @endif

                {{-- OPTION 1: ALL records --}}
                <div class="print-option mb-3">
                    <div class="p-3 border rounded">
                        <h5 class="mb-1">
                            <i class="bi bi-collection text-success me-2"></i>
                            All Records
                        </h5>
                        <small class="text-muted d-block mb-3">
                            Include every {{ $type }} logbook entry ever recorded.
                        </small>
                        
                        <div class="d-flex gap-2">
                            <form method="GET" action="{{ route('logbooks.print') }}" target="_blank" class="m-0">
                                <input type="hidden" name="type"   value="{{ $type }}">
                                <input type="hidden" name="search" value="{{ $search }}">
                                <button type="submit" class="btn btn-outline-success">
                                    <i class="bi bi-printer"></i> Print All
                                </button>
                            </form>

                            <form method="GET" action="{{ route('logbooks.export') }}" target="_blank" class="m-0">
                                <input type="hidden" name="type"   value="{{ $type }}">
                                <input type="hidden" name="search" value="{{ $search }}">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-download"></i> Download All (CSV)
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- OPTION 2: By MONTH --}}
                <div class="print-option mb-3">
                    <div class="p-3 border rounded">
                        <h5 class="mb-1">
                            <i class="bi bi-calendar-month text-success me-2"></i>
                            By Month
                        </h5>
                        <small class="text-muted d-block mb-3">
                            Select a month from the list of months that have records.
                        </small>

                        <form method="GET" action="{{ route('logbooks.print') }}" target="_blank" id="monthForm">
                            <input type="hidden" name="type"   value="{{ $type }}">
                            <input type="hidden" name="search" value="{{ $search }}">
                            
                            <div class="row g-2 align-items-end">
                                <div class="col-md-12 mb-2">
                                    <label class="form-label">Month</label>
                                    <select name="month" id="monthSelect" class="form-select" required>
                                        <option value="">— Select a month —</option>
                                        @forelse($availableMonths as $m)
                                            <option value="{{ $m->ym }}">
                                                {{ \Carbon\Carbon::createFromFormat('Y-m', $m->ym)->format('F Y') }}
                                                ({{ $m->total }} record{{ $m->total != 1 ? 's' : '' }})
                                            </option>
                                        @empty
                                            <option value="" disabled>No records available</option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="col-md-12 d-flex gap-2">
                                    <button type="submit" class="btn btn-outline-success" {{ $availableMonths->isEmpty() ? 'disabled' : '' }}>
                                        <i class="bi bi-printer"></i> Print Month
                                    </button>
                                    <button type="button" onclick="downloadMonth()" class="btn btn-success" {{ $availableMonths->isEmpty() ? 'disabled' : '' }}>
                                        <i class="bi bi-download"></i> Download Month (CSV)
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- OPTION 3: Custom DATE RANGE --}}
                <div class="print-option mb-3">
                    <div class="p-3 border rounded">
                        <h5 class="mb-1">
                            <i class="bi bi-calendar-range text-success me-2"></i>
                            Custom Date Range
                        </h5>
                        <small class="text-muted d-block mb-3">
                            Choose a From and To date for a custom range.
                        </small>

                        <form method="GET" action="{{ route('logbooks.print') }}" target="_blank" id="rangeForm">
                            <input type="hidden" name="type"   value="{{ $type }}">
                            <input type="hidden" name="search" value="{{ $search }}">

                            <div class="row g-2 align-items-end">
                                <div class="col-md-6">
                                    <label class="form-label">From</label>
                                    <input type="date" name="from" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">To</label>
                                    <input type="date" name="to" class="form-control">
                                </div>
                                <div class="col-md-12 mt-3 d-flex gap-2">
                                    <button type="submit" class="btn btn-outline-success">
                                        <i class="bi bi-printer"></i> Print Range
                                    </button>
                                    <button type="button" onclick="downloadRange()" class="btn btn-success">
                                        <i class="bi bi-download"></i> Download Range (CSV)
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

{{-- JavaScript to handle download submissions --}}
<script>
    function downloadMonth() {
        const monthSelect = document.getElementById('monthSelect');
        if (!monthSelect.value) {
            alert('Please select a month first.');
            return;
        }
        
        const form = document.getElementById('monthForm');
        const originalAction = form.action;
        
        // Change action to the export route
        form.action = "{{ route('logbooks.export') }}";
        form.submit();
        
        // Restore action in case user hits back
        setTimeout(() => { form.action = originalAction; }, 1000);
    }

    function downloadRange() {
        const form = document.getElementById('rangeForm');
        const originalAction = form.action;
        
        // Change action to the export route
        form.action = "{{ route('logbooks.export') }}";
        form.submit();
        
        // Restore action in case user hits back
        setTimeout(() => { form.action = originalAction; }, 1000);
    }
</script>

@endsection