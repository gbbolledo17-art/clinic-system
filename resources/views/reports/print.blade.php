<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clinic Report — {{ now()->format('F d, Y') }}</title>
    <style>
        /* ========== PAGE SETUP (PORTRAIT A4) ========== */
        @page {
            size: A4 portrait;
            margin: 10mm 12mm 20mm 12mm; /* Increased bottom margin for fixed footer */
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5px;
            color: #000;
        }

        /* ========== STICKY FOOTER SETUP (For Print) ========== */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* This wrapper holds everything except the footer */
        .content-wrapper {
            flex: 1;
            padding: 15px;
            padding-bottom: 60px; /* Space reserved so content doesn't overlap footer */
            margin-bottom: 10px;
            border: 1px dashed #ccc;
        }

        /* ========== HEADER (Flexbox Layout) ========== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #1a5c1a;
            padding-bottom: 8px;
            margin-bottom: 12px;
            width: 100%;
        }

        /* Logo on the Left */
        .header-left {
            display: flex;
            align-items: center;
        }
        
        .header-left img {
            height: 75px;
            width: auto;
        }

        /* Doc Code on the Top Right */
        .header-right {
            text-align: right;
            font-size: 9px;
            line-height: 1.6;
            color: #333;
            margin-top: 2px;
        }
        
        .header-right .label { 
            font-weight: bold; 
        }

        /* ========== TITLE ========== */
        .title-block {
            text-align: center;
            margin: 10px 0 20px 0;
        }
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

        /* ========== TABLES ========== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            margin-bottom: 15px;
            table-layout: fixed;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: middle;
            font-size: 10.5px;
            word-wrap: break-word;
        }
        table thead th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 10.5px;
            letter-spacing: 0.5px;
        }
        
        /* Summary Table */
        table.summary-table th {
            width: 60%;
            text-align: left;
            background: #fafafa;
        }
        table.summary-table td {
            text-align: right;
            font-weight: bold;
        }

        /* ========== FOOTER ========== */
        .footer {
            background: #1a5c1a;
            color: #fff;
            padding: 6px 10px;
            font-size: 9px;
            width: 100%;
            border-radius: 2px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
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
        .footer-left .sep {
            margin: 0 6px;
            font-style: normal;
            opacity: 0.7;
        }
        .footer-right {
            text-align: right;
            width: 150px;
        }
        .footer-right img {
            height: 22px;
            margin-left: 5px;
            vertical-align: middle;
        }

        /* ========== PRINT RULES (TRUE STICKY FOOTER) ========== */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                height: 100vh;
                display: block; /* Reset flex for print */
            }

            .no-print { display: none !important; }
            
            .content-wrapper {
                border: none;
                padding: 0;
                /* Leave space at the bottom so content doesn't hide under footer */
                padding-bottom: 60px; 
            }

            /* FIXED FOOTER: Pinned to bottom of every printed page */
            .footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                background: #1a5c1a;
                color: #fff;
                padding: 6px 10px;
            }

            /* Make table headers repeat on multi-page tables */
            table thead { display: table-header-group; }
            table tr    { page-break-inside: avoid; }
        }

        /* Screen-only toolbar */
        .toolbar {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 999;
            display: flex;
            gap: 6px;
        }
        .toolbar button {
            background: #1a5c1a;
            color: #fff;
            border: 0;
            padding: 8px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        .toolbar button.secondary { background: #666; }
    </style>
</head>
<body>

{{-- SCREEN-ONLY TOOLBAR --}}
<div class="toolbar no-print">
    <button onclick="window.print()">🖨️ Print Report</button>
    <button class="secondary" onclick="window.close()">Close</button>
</div>

<!-- WRAPPER: Holds content, pushes footer down -->
<div class="content-wrapper">

    {{-- ============ HEADER (Logo Left, Doc Code Right) ============ --}}
    <div class="header">
        <!-- Logo on the Left -->
        <div class="header-left">
            <img src="{{ asset('images/logo.png') }}" alt="NWSSU Logo">
        </div>

        <!-- Doc Code on the Top Right -->
        <div class="header-right">
            <div><span class="label">Doc. Code:</span> UMC-QF-03</div>
            <div><span class="label">Revision No.:</span> 01</div>
            <div><span class="label">Effective Date:</span> March 21, 2023</div>
        </div>
    </div>

    {{-- ============ TITLE ============ --}}
    <div class="title-block">
        <div class="center-name">CAMPUS CLINIC</div>
        <div class="report-title">CLINIC SYSTEM REPORT</div>
        <div class="report-subtitle">Generated on: {{ now()->format('F d, Y h:i A') }}</div>
    </div>

    {{-- ============ SUMMARY ============ --}}
    <div class="section-header">Summary</div>
    <table class="summary-table">
        <tbody>
            <tr>
                <th>Total Students</th>
                <td>{{ $totalStudents }}</td>
            </tr>
            <tr>
                <th>Total Employees</th>
                <td>{{ $totalEmployees }}</td>
            </tr>
            <tr>
                <th>Total Visits</th>
                <td>{{ $totalVisits }}</td>
            </tr>
            <tr>
                <th>Visits This Month</th>
                <td>{{ $visitsThisMonth }}</td>
            </tr>
        </tbody>
    </table>

    {{-- ============ RECENT VISITS ============ --}}
    <div class="section-header">Recent Visits (Last 20)</div>
    <table>
        <thead>
            <tr>
                <th style="width: 20%;">Date</th>
                <th style="width: 35%;">Patient</th>
                <th style="width: 15%;">Type</th>
                <th style="width: 30%;">Reason</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentVisits as $v)
            <tr>
                <td style="text-align:center;">{{ \Carbon\Carbon::parse($v->visit_datetime)->format('M d, Y') }}</td>
                <td><strong>{{ $v->patient->full_name ?? 'N/A' }}</strong></td>
                <td style="text-align:center;">{{ ucfirst($v->patient->type ?? '') }}</td>
                <td>{{ $v->reason_of_visit }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 20px; color: #666;">
                    No recent visits recorded.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div> <!-- END OF CONTENT WRAPPER -->

{{-- ============ STICKY FOOTER ============ --}}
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

</body>
</html>