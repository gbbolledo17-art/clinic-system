@extends('layouts.app')

@section('title', 'New Log Entry - ' . ucfirst($type))

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4>New Log Entry for {{ ucfirst($type) }}</h4>

        <form method="POST" action="{{ route('logbooks.store') }}">
            @csrf

            {{-- Keep the type so redirect works --}}
            <input type="hidden" name="type" value="{{ $type }}">

            <div class="row g-3">
                {{-- Patient (Searchable) --}}
                <div class="col-md-6">
                    <label class="form-label">Select Patient</label>
                    <select name="patient_id" id="patient_id" class="form-select" required>
                        <option value="">-- Select --</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->unique_id }} - {{ $p->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Visit Date & Time (Live, but NOT required — server fills if blank) --}}
                <div class="col-md-6">
                    <label class="form-label d-flex justify-content-between">
                        <span>Date & Time of Visit</span>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> <span id="liveClock">--:--:--</span>
                        </small>
                    </label>
                    <input type="datetime-local" name="visit_datetime" id="visit_datetime"
                           class="form-control">
                    <small class="text-muted">
                        Auto-filled with current time. Leave as-is or change it.
                    </small>
                </div>

                {{-- Reason of Visit --}}
                <div class="col-md-12">
                    <label class="form-label">Reason of Visit</label>
                    <textarea name="reason_of_visit" class="form-control" rows="3" required></textarea>
                </div>
            </div>

            <button class="btn btn-primary mt-3">
                <i class="bi bi-save me-1"></i> Save Log Entry
            </button>
            <a href="{{ route('logbooks.index', ['type' => $type]) }}"
               class="btn btn-secondary mt-3">
                Cancel
            </a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // ---------- Select2 ----------
        $('#patient_id').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Search patient by name or ID --',
            allowClear: true,
            width: '100%'
        });

        // ---------- Live real-time clock ----------
        const dtInput   = document.getElementById('visit_datetime');
        const clockEl   = document.getElementById('liveClock');
        let userTouched = false;

        // Format a Date to "YYYY-MM-DDTHH:MM" (browsers ignore seconds in datetime-local)
        function toLocalISO(date) {
            const pad = n => String(n).padStart(2, '0');
            return date.getFullYear() + '-' +
                   pad(date.getMonth() + 1) + '-' +
                   pad(date.getDate()) + 'T' +
                   pad(date.getHours()) + ':' +
                   pad(date.getMinutes());
        }

        function tick() {
            const now = new Date();

            // Live clock label (HH:MM:SS)
            if (clockEl) clockEl.textContent = now.toLocaleTimeString();

            // Auto-fill only if user hasn't touched it
            if (!userTouched && dtInput) {
                dtInput.value = toLocalISO(now);
            }
        }

        if (dtInput) {
            dtInput.addEventListener('input',  () => { userTouched = true; });
            dtInput.addEventListener('change', () => { userTouched = true; });
        }

        // Run immediately + every second
        tick();
        setInterval(tick, 1000);

        // ---------- Safety net on submit ----------
        // If for any reason the input is empty at submit, fill it RIGHT before sending
        $('form').on('submit', function () {
            if (dtInput && !dtInput.value) {
                dtInput.value = toLocalISO(new Date());
            }
        });
    });
</script>
@endpush