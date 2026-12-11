<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Patients Daily Census</title>
    <style>
        /* ========== PAGE SETUP (LANDSCAPE A4) ========== */
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 15mm 12mm; 
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #000;
        }

        /* ========== THE MAGIC LAYOUT ========== */
        /* This forces the browser to repeat header/footer on every page */
        table.layout-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* The wrapper for the header */
        thead.header-group {
            display: table-header-group; 
        }

        /* The wrapper for the footer */
        tfoot.footer-group {
            display: table-footer-group; 
        }

        /* The main content wrapper */
        tbody.main-content {
            /* This ensures it takes up the available space */
        }

        /* ========== HEADER ========== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #1a5c1a;
            padding-bottom: 8px;
            margin-bottom: 12px;
            width: 100%;
        }

        .header-left { display: flex; align-items: center; }
        .header-left img { height: 70px; width: auto; }

        .header-right {
            text-align: right;
            font-size: 9px;
            line-height: 1.6;
            color: #333;
            margin-top: 2px;
        }
        .header-right .label { font-weight: bold; }

        /* ========== TITLE ========== */
        .title-block {
            text-align: center;
            margin: 8px 0 12px 0;
        }
        .title-block .center-name {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #1a5c1a;
            margin: 0;
        }
        .title-block .report-title {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 4px 0 0 0;
        }
        .title-block .filter-note {
            font-size: 10px;
            margin-top: 4px;
            font-style: italic;
            color: #444;
        }

        /* ========== MAIN TABLE ========== */
        table.census {
            width: 100%; /* FIX: Ensures the table spans the full width */
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 15px;
        }

        table.census th, table.census td {
            border: 1px solid #000;
            padding: 4px 5px;
            vertical-align: top;
            font-size: 10px;
            word-wrap: break-word;
        }

        table.census thead th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 10.5px;
            padding: 5px 4px;
            display: table-cell; /* FIX: Resets to normal table cell */
        }

        table.census .col-date    { width: 8%;  }
        table.census .col-name    { width: 18%; }
        table.census .col-dept    { width: 13%; }
        table.census .col-age     { width: 5%;  text-align: center; }
        table.census .col-sex     { width: 5%;  text-align: center; }
        table.census .col-compl   { width: 17%; }
        table.census .col-assess  { width: 17%; }
        table.census .col-diag    { width: 17%; }

        table.census tbody td { height: 20px; }

        .empty-msg {
            text-align: center;
            padding: 20px !important;
            font-style: italic;
            color: #666;
        }

        /* ========== FOOTER ========== */
        .footer {
            background: #1a5c1a;
            color: #fff;
            padding: 6px 10px;
            font-size: 9.5px;
            width: 100%;
            border-radius: 2px;
        }

        .footer-table { width: 100%; border-collapse: collapse; }
        .footer-table td { vertical-align: middle; padding: 0; color: #fff; border: none; }
        
        .footer-left {
            text-align: left;
            font-style: italic;
            font-size: 10px;
            letter-spacing: 0.3px;
        }
        .footer-left .sep { margin: 0 8px; font-style: normal; opacity: 0.7; }
        
        .footer-right { text-align: right; width: 200px; }
        .footer-right img { height: 26px; margin-left: 6px; vertical-align: middle; }

        /* ========== PRINT RULES ========== */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print { display: none !important; }
            table.census tr { page-break-inside: avoid; }
        }

        /* ========== SCREEN ONLY STYLES ========== */
        @media screen {
            body { padding: 20px; background: #525659; }
            .layout-table { background: #fff; padding: 40px; margin: 0 auto; max-width: 297mm; box-shadow: 0 0 10px rgba(0,0,0,0.5); }
            
            .toolbar {
                position: fixed; top: 10px; right: 10px; z-index: 999;
                display: flex; gap: 6px;
            }
            .toolbar button, .toolbar a {
                background: #1a5c1a; color: #fff; border: 0; padding: 8px 14px;
                border-radius: 4px; cursor: pointer; font-size: 12px; text-decoration: none;
            }
            .toolbar button.secondary { background: #666; }
        }
    </style>
</head>
<body>

{{-- SCREEN-ONLY TOOLBAR --}}
<div class="toolbar no-print">
    <button onclick="window.print()">🖨️ Print</button>
    
    {{-- DOWNLOAD BUTTON --}}
    <a href="{{ route('census.export', request()->query()) }}">
        📥 Download CSV
    </a>

    <button class="secondary" onclick="window.close()">Close</button>
</div>

<!-- THE MAGIC TABLE WRAPPER -->
<table class="layout-table">

    <!-- HEADER (Repeats on every page) -->
    <thead class="header-group">
        <tr>
            <td>
                <div class="header">
                    <div class="header-left">
                        <img src="{{ asset('images/logo.png') }}" alt="NWSSU Logo">
                    </div>
                    <div class="header-right">
                        <div><span class="label">Doc. Code:</span> UMC-QF-06</div>
                        <div><span class="label">Revision No.:</span> 01</div>
                        <div><span class="label">Effective Date:</span> March 21, 2023</div>
                    </div>
                </div>
            </td>
        </tr>
    </thead>

    <!-- FOOTER (Repeats on every page) -->
    <tfoot class="footer-group">
        <tr>
            <td>
                <div class="footer">
                    <table class="footer-table">
                        <tr>
                            <td class="footer-left">
                                Rueda Street, Calbayog City, Samar, Philippines
                                <span class="sep">|</span>
                                +63 (055) 533 9857
                                <span class="sep">|</span>
                                main@nwssu.edu.ph
                                <span class="sep">|</span>
                                www.nwssu.edu.ph
                            </td>
                            <td class="footer-right">
                                <img src="{{ asset('images/qr.jpg') }}" alt="QR">
                                <img src="{{ asset('images/Picture3.jpg') }}" alt="ISO">
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </tfoot>

    <!-- MAIN CONTENT -->
    <tbody class="main-content">
        <tr>
            <td>
                {{-- TITLE (Only prints on Page 1) --}}
                <div class="title-block">
                    <div class="center-name">CAMPUS CLINIC</div>
                    <div class="report-title">MEDICAL PATIENTS DAILY CENSUS</div>
                    <div class="filter-note">
                        @if($mode === 'day')
                            {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
                        @elseif($mode === 'month')
                            {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}
                        @else
                            All Records
                        @endif
                        &nbsp;•&nbsp;
                        {{ $type === 'all' ? 'All Patients' : ucfirst($type) . 's' }}
                    </div>
                </div>

                {{-- MAIN DATA TABLE --}}
                <table class="census">
                    <thead>
                        <tr>
                            <th class="col-date">Date</th>
                            <th class="col-name">Name</th>
                            <th class="col-dept">Department</th>
                            <th class="col-age">Age</th>
                            <th class="col-sex">Sex</th>
                            <th class="col-compl">Complaints</th>
                            <th class="col-assess">Assessment</th>
                            <th class="col-diag">Diagnosis/Treatment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($census as $record)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($record->visit_date)->format('m/d/Y') }}</td>
                                <td>{{ $record->patient->full_name ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $p    = $record->patient;
                                        $dept = $p->department ?? null;
                                        $prog = $p->program ?? null;
                                        $work = $p->work_status ?? null;
                                    @endphp
                                    @if($dept)
                                        {{ $dept }}{{ $prog ? ' - ' . $prog : '' }}
                                    @elseif($prog)
                                        {{ $prog }}
                                    @elseif($work)
                                        {{ $work }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="col-age">
                                    {{ $record->patient->birthdate ? \Carbon\Carbon::parse($record->patient->birthdate)->age : 'N/A' }}
                                </td>
                                <td class="col-sex">
                                    {{ ucfirst($record->patient->sex ?? $record->patient->gender ?? 'N/A') }}
                                </td>
                                <td>{{ $record->complaint ?? 'N/A' }}</td>
                                <td>{{ $record->diagnosis ?? 'N/A' }}</td>
                                <td>{{ $record->treatment ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty-msg">No medical records match the filter.</td>
                            </tr>
                        @endforelse

                        {{-- Pad with empty rows to make the table look full --}}
                        @php
                            $minRows  = 18;
                            $current  = $census->count();
                            $padCount = max(0, $minRows - $current);
                        @endphp
                        @for($i = 0; $i < $padCount; $i++)
                            <tr style="color: transparent;">
                                <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                                <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>

</table>

</body>
</html>