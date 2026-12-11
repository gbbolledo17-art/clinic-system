<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Clinic System') }}</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    {{-- Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    {{-- Select2 Bootstrap 5 Theme --}}
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
</head>
<body>

<div class="wrapper">
    {{-- ============ SIDEBAR ============ --}}
    <nav class="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-hospital"></i>
            <span>NWSSU Clinic</span>
        </div>

        <div class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <div class="link-left">
                    <i class="bi bi-speedometer2 menu-icon"></i>
                    <span>Dashboard</span>
                </div>
            </a>

            {{-- ========== LOGBOOK ========== --}}
            <div class="sidebar-section">Logbook</div>
            <a href="{{ route('logbooks.index', ['type' => 'student']) }}"
               class="sidebar-link {{ request()->routeIs('logbooks.*') && request('type') == 'student' ? 'active' : '' }}">
                <div class="link-left">
                    <i class="bi bi-journal-text menu-icon"></i>
                    <span>Student Logbook</span>
                </div>
            </a>
            <a href="{{ route('logbooks.index', ['type' => 'employee']) }}"
               class="sidebar-link {{ request()->routeIs('logbooks.*') && request('type') == 'employee' ? 'active' : '' }}">
                <div class="link-left">
                    <i class="bi bi-journal-text menu-icon"></i>
                    <span>Employee Logbook</span>
                </div>
            </a>

            {{-- ========== MEDICAL RECORDS ========== --}}
            <div class="sidebar-section">Medical Records</div>
            <a href="#medicalRecordsMenu" class="sidebar-link"
               data-bs-toggle="collapse" role="button"
               aria-expanded="{{ request()->routeIs('medical-records.*') || request()->routeIs('records.*') ? 'true' : 'false' }}"
               aria-controls="medicalRecordsMenu">
                <div class="link-left">
                    <i class="bi bi-folder2-open menu-icon"></i>
                    <span>Medical Records</span>
                </div>
                <i class="bi bi-chevron-right arrow-icon"></i>
            </a>

            <div class="collapse {{ request()->routeIs('medical-records.*') || request()->routeIs('records.*') ? 'show' : '' }}"
                 id="medicalRecordsMenu">
                <div class="submenu">
                    <a href="{{ route('medical-records.index', ['type' => 'student']) }}"
                       class="{{ request()->routeIs('medical-records.*') && request('type') == 'student' ? 'active-sub' : '' }}">
                        <i class="bi bi-person me-2"></i> Student Records
                    </a>
                    <a href="{{ route('medical-records.index', ['type' => 'employee']) }}"
                       class="{{ request()->routeIs('medical-records.*') && request('type') == 'employee' ? 'active-sub' : '' }}">
                        <i class="bi bi-person-badge me-2"></i> Employee Records
                    </a>
                    <a href="{{ route('patients.index', ['type' => 'student']) }}"
                       class="{{ request()->routeIs('records.create') ? 'active-sub' : '' }}">
                        <i class="bi bi-pencil-square me-2"></i> Encode Record
                    </a>
                </div>
            </div>

            {{-- ========== MANAGEMENT ========== --}}
            <div class="sidebar-section">Management</div>
            <a href="{{ route('patients.manage', ['type' => 'student']) }}"
               class="sidebar-link {{ (request()->routeIs('patients.manage') || request()->routeIs('patients.create') || request()->routeIs('patients.import.form')) && request('type') == 'student' ? 'active' : '' }}">
                <div class="link-left">
                    <i class="bi bi-people menu-icon"></i>
                    <span>Manage Students</span>
                </div>
            </a>
            <a href="{{ route('patients.manage', ['type' => 'employee']) }}"
               class="sidebar-link {{ (request()->routeIs('patients.manage') || request()->routeIs('patients.create') || request()->routeIs('patients.import.form')) && request('type') == 'employee' ? 'active' : '' }}">
                <div class="link-left">
                    <i class="bi bi-person-badge menu-icon"></i>
                    <span>Manage Employees</span>
                </div>
            </a>

            {{-- NEW: INVENTORY MENU --}}
            <a href="{{ route('inventory.index') }}"
               class="sidebar-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                <div class="link-left">
                    <i class="bi bi-box-seam menu-icon"></i>
                    <span>Medicine Inventory</span>
                </div>
            </a>

            {{-- ========== ANALYTICS ========== --}}
            <div class="sidebar-section">Analytics</div>
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <div class="link-left">
                    <i class="bi bi-bar-chart menu-icon"></i>
                    <span>Reports</span>
                </div>
            </a>
            <a href="{{ route('census.index') }}" class="sidebar-link {{ request()->routeIs('census.*') ? 'active' : '' }}">
                <div class="link-left">
                    <i class="bi bi-clipboard-data menu-icon"></i>
                    <span>Daily Census</span>
                </div>
            </a>
        </div>
    </nav>

    {{-- ============ MAIN CONTENT ============ --}}
    <div class="main-content">
        <div class="navbar-top">
            <h5>@yield('title', 'Dashboard')</h5>
            <div class="navbar-user">
                <span><i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name ?? 'Admin' }}</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('import_errors'))
            <div class="alert alert-warning alert-dismissible fade show">
                <h6 class="fw-bold"><i class="bi bi-exclamation-triangle me-1"></i> Some rows were not imported:</h6>
                <ul class="mb-0 ps-3" style="max-height: 200px; overflow-y: auto;">
                    @foreach(session('import_errors') as $err)
                        <li><small>{{ $err }}</small></li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

{{-- jQuery (required by Select2) --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
{{-- Select2 JS --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- Bootstrap Bundle JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

{{-- Page-specific scripts --}}
@stack('scripts')
</body>
</html>