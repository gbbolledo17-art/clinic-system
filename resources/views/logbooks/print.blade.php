<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst($type ?? 'Student') }} Logbook — {{ $periodLabel ?? 'All Records' }}</title>
    <style>
        /* ========== PAGE SETUP (LANDSCAPE A4) ========== */
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 15mm 12mm; /* Top, Right, Bottom, Left */
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5px;
            color: #000;
        }

        /* ========== THE MAGIC LAYOUT ========== */
        /* This forces the browser to repeat the header and footer on EVERY page */
        table.layout-table {
            width: 100%;
            border-collapse: collapse;
        }

        thead.header-group {
            display: table-header-group; /* Repeats Header on Page 1, 2, 3... */
        }

        tfoot.footer-group {
            display: table-footer-group; /* Pins Footer to bottom of Page 1, 2, 3... */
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
        .header-left img { height: 75px; width: auto; }
        .header-right {
            text-align: right;
            font-size: 9px;
            line-height: 1.6;
            color: #333;
            margin-top: 2px;
        }
        .header-right .label { font-weight: bold; }

        /* ========== TITLE ========== */
        .title-block { text-align: center; margin: 10px 0 20px 0; }
        .title-block .center-name {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #1a5c1a;
            margin: 0;
        }
        .title-block .report-title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 4px 0 0 0;
        }
        .title-block .report-subtitle {
            font-size: 10px;
            color: #555;
            margin-top: 5px;
        }

        /* ========== META BAR ========== */
        .meta-bar {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #333;
            margin-bottom: 10px;
            padding: 6px 10px;
            background: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 2px;
            flex-wrap: wrap;
            gap: 6px;
        }
        .meta-bar strong { color: #1a5c1a; }

        /* ========== SECTIONS ========== */
        .section-header {
            font-weight: bold;
            color: #1a5c1a;
            text-transform: uppercase;
            margin: 15px 0 6px 0;
            font-size: 11px;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 3px;
        }

        /* ========== DATA TABLE ========== */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            margin-bottom: 15px;
            table-layout: fixed;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: middle;
            font-size: 10px;
            word-wrap: break-word;
        }
        table.data-table thead th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 10px;
            letter-spacing: 0.5px;
            display: table-cell;
        }

        tbody tr:nth-child(even) { background-color: #fafafa; }

        .no-entries {
            text-align: center;
            padding: 30px;
            color: #999;
            font-style: italic;
        }

        /* ========== FOOTER ========== */
        .footer {
            background: #1a5c1a;
            color: #fff;
            padding: 6px 10px;
            font-size: 9px;
            width: 100%;
            border-radius: 2px;
            margin-top: 10px;
        }
        .footer-table { width: 100%; border-collapse: collapse; }
        .footer-table td {
            vertical-align: middle;
            padding: 0;
            color: #fff;
            border: none;
        }
        .footer-left {
            text-align: center;
            font-style: italic;
            font-size: 9.5px;
            letter-spacing: 0.3px;
        }
        .footer-left .sep { margin: 0 6px; font-style: normal; opacity: 0.7; }
        .footer-right { text-align: right; width: 150px; }
        .footer-right img { height: 22px; margin-left: 5px; vertical-align: middle; }

        /* ========== PRINT RULES ========== */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print { display: none !important; }
            
            /* Ensure rows don't break across pages */
            table.data-table tr { page-break-inside: avoid; }
        }

        /* ========== SCREEN ONLY STYLES ========== */
        @media screen {
            body { padding: 20px; background: #525659; }
            .layout-table { background: #fff; padding: 40px; margin: 0 auto; max-width: 297mm; box-shadow: 0 0 10px rgba(0,0,0,0.5); }
            
            .toolbar {
                position: fixed;
                top: 10px;
                right: 10px;
                z-index: 999;
                display: flex;
                gap: 6px;
            }
            .toolbar button, .toolbar a {
                background: #1a5c1a;
                color: #fff;
                border: 0;
                padding: 8px 14px;
                border-radius: 4px;
                cursor: pointer;
                font-size: 12px;
                text-decoration: none;
            }
            .toolbar button.secondary { background: #666; }
        }
    </style>
</head>
<body>

{{-- SCREEN-ONLY TOOLBAR --}}
<div class="toolbar no-print">
    <button onclick="window.print()">🖨️ Print Report</button>
    
    {{-- DOWNLOAD BUTTON --}}
    <a href="{{ route('logbooks.export', request()->query()) }}">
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
                        <div><span class="label">Doc. Code:</span> UMC-QF-03</div>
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
                    <div class="report-title">{{ strtoupper($type ?? 'STUDENT') }} LOGBOOK REPORT</div>
                    <div class="report-subtitle">Generated on: {{ now()->format('F d, Y h:i A') }}</div>
                </div>

                {{-- META BAR --}}
                <div class="meta-bar">
                    <span><strong>Type:</strong> {{ ucfirst($type ?? 'Student') }}</span>
                    <span><strong>Period:</strong> {{ $periodLabel ?? 'All Records' }}</span>
                    <span><strong>Total Records:</strong> {{ $logbooks->count() ?? 0 }}</span>
                    @if(!empty($search))
                        <span><strong>Search:</strong> "{{ $search }}"</span>
                    @endif
                </div>

                {{-- LOGBOOK TABLE --}}
                <div class="section-header">Logbook Records</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 12%;">Date &amp; Time</th>
                            <th style="width: 10%;">{{ ($type ?? 'student') === 'student' ? 'Student ID' : 'Access ID' }}</th>
                            <th style="width: 15%;">Name</th>
                            <th style="width: 12%;">{{ ($type ?? 'student') === 'student' ? 'Program' : 'Work Status' }}</th>
                            <th style="width: 5%;">Year</th>
                            <th style="width: 5%;">Sex</th>
                            <th style="width: 16%;">Address</th>
                            <th style="width: 25%;">Reason of Visit</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($logbooks as $log)
                        <tr>
                            <td style="text-align:center;">
                                {{ \Carbon\Carbon::parse($log->visit_datetime)->format('M d, Y h:i A') }}
                            </td>
                            <td style="text-align:center;">{{ $log->student_id_access }}</td>
                            <td><strong>{{ $log->patient->full_name ?? 'N/A' }}</strong></td>
                            <td>
                                @if(($type ?? 'student') === 'student')
                                    {{ $log->patient->program ?? $log->program_work_status ?? '—' }}
                                @else
                                    {{ $log->patient->work_status ?? $log->program_work_status ?? '—' }}
                                @endif
                            </td>
                            <td style="text-align:center;">{{ $log->year ?? '—' }}</td>
                            <td style="text-align:center;">{{ ucfirst($log->sex) }}</td>
                            <td>{{ $log->address }}</td>
                            <td>{{ $log->reason_of_visit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="no-entries">No logbook entries found for the selected period.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>

</table>

<script>
    // Auto-open the print dialog when the page finishes loading
    window.addEventListener('load', function () {
        setTimeout(function() {
            window.print();
        }, 400);
    });
</script>

</body>
</html>