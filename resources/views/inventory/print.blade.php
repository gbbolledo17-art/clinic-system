<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Report — {{ $month }}</title>
    <style>
        /* ========== PAGE SETUP (LANDSCAPE A4) ========== */
        @page {
            size: A4 landscape;
            margin: 10mm 10mm 15mm 10mm;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5px; /* Reduced font slightly to fit all columns */
            color: #000;
        }

        /* ========== STICKY FOOTER SETUP ========== */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content-wrapper {
            flex: 1;
            border: 1px dashed #ccc;
            padding: 15px;
            margin-bottom: 10px;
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
        .header-left img { height: 60px; width: auto; }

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
            font-size: 14px;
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
        table.inventory {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 15px;
        }

        table.inventory th, table.inventory td {
            border: 1px solid #000;
            padding: 3px;
            vertical-align: middle;
            text-align: center;
            word-wrap: break-word;
            font-size: 8.5px;
        }

        table.inventory th {
            background: #f0f0f0;
            font-weight: bold;
            padding: 4px 2px;
        }

        /* Column Widths (Sum = 100%) */
        .col-class { width: 9%; }
        .col-no { width: 2%; }
        .col-name { width: 15%; text-align: left; }
        .col-bal { width: 6%; }
        .col-date { width: 6%; }
        .col-qtyinv { width: 5%; }
        .col-qtyrec { width: 5%; }
        .col-disc { width: 5%; }
        .col-expdate { width: 6%; }
        .col-lot { width: 6%; }
        .col-unit { width: 5%; }
        .col-beg { width: 6%; }
        .col-disp { width: 6%; }
        .col-exp { width: 6%; }
        .col-end { width: 6%; }

        /* ========== SIGNATURES ========== */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding: 0 40px;
            font-size: 10px;
            page-break-inside: avoid;
        }
        .sig-box { text-align: center; }
        .sig-line { border-bottom: 1px solid #000; width: 200px; margin-bottom: 5px; }
        .sig-name { font-weight: bold; text-transform: uppercase; }
        .sig-title { font-size: 9px; }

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
                height: 100vh;
            }
            .no-print { display: none !important; }
            .content-wrapper { border: none; padding: 0; }
            
            table.inventory thead { display: table-header-group; }
            table.inventory tr    { page-break-inside: avoid; }
        }

        /* ========== SCREEN ONLY STYLES ========== */
        @media screen {
            body { padding: 20px; background: #525659; }
            .content-wrapper { background: #fff; padding: 40px; margin: 0 auto; max-width: 297mm; box-shadow: 0 0 10px rgba(0,0,0,0.5); }
            
            .toolbar {
                position: fixed; top: 10px; right: 10px; z-index: 999;
                display: flex; gap: 6px;
            }
            .toolbar button {
                background: #1a5c1a; color: #fff; border: 0; padding: 8px 14px;
                border-radius: 4px; cursor: pointer; font-size: 12px;
            }
            .toolbar button.secondary { background: #666; }
        }
    </style>
</head>
<body>

<div class="toolbar no-print">
    <button onclick="window.print()">🖨️ Print Report</button>
    <button class="secondary" onclick="window.close()">Close</button>
</div>

<div class="content-wrapper">

    {{-- HEADER --}}
    <div class="header">
        <div class="header-left">
            <img src="{{ asset('images/logo.png') }}" alt="NWSSU Logo">
        </div>
        <div class="header-right">
            <div><span class="label">Doc. Code:</span> UMC-QF-04</div>
            <div><span class="label">Revision No.:</span> 01</div>
            <div><span class="label">Effective Date:</span> March 21, 2023</div>
        </div>
    </div>

    {{-- TITLE --}}
    <div class="title-block">
        <div class="center-name">CAMPUS CLINIC</div>
        <div class="report-title">MEDICAL AND DENTAL CLINIC MEDICINES AND SUPPLIES INVENTORY FORM</div>
        <div class="filter-note">
            <strong>MONTH AND YEAR OF:</strong> {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }} <br>
            <strong>Date of Inventory:</strong> {{ \Carbon\Carbon::now()->format('F d, Y') }}
        </div>
    </div>

    {{-- INVENTORY TABLE --}}
    <table class="inventory">
        <thead>
            <tr>
                <th rowspan="2" class="col-class">Therapeutic Class</th>
                <th rowspan="2" class="col-no">NO.</th>
                <th rowspan="2" class="col-name">Name of Medicines/ Supply/ Equipment (Generic/ Brand)</th>
                <th rowspan="2" class="col-bal">Balance of Last Month</th>
                <th colspan="4">Medicines Purchased and Received</th>
                <th rowspan="2" class="col-expdate">Expiry Date</th>
                <th rowspan="2" class="col-lot">Lot. No.</th>
                <th rowspan="2" class="col-unit">Unit</th>
                <th rowspan="2" class="col-beg">Beginning Stocks of the Month</th>
                <th rowspan="2" class="col-disp">Qty. Dispensed</th>
                <th rowspan="2" class="col-exp">Qty. Expired Medicines</th>
                <th rowspan="2" class="col-end">End of the Month Stock</th>
            </tr>
            <tr>
                <th class="col-date">Date Purchase Received</th>
                <th class="col-qtyinv">Qty. Stated in the Invoice Receipt</th>
                <th class="col-qtyrec">Actual Quantity Received</th>
                <th class="col-disc">Total Discrepancy (d = b-c)</th>
            </tr>
        </thead>
        <tbody>
            @php $count = 1; @endphp
            @forelse($medicines as $med)
                @forelse($med->batches as $batch)
                    <tr>
                        @if($loop->first)
                            <td rowspan="{{ $med->batches->count() }}">{{ $med->therapeutic_class }}</td>
                            <td rowspan="{{ $med->batches->count() }}">{{ $count++ }}</td>
                            <td rowspan="{{ $med->batches->count() }}" style="text-align: left;">{{ $med->name }}</td>
                        @endif
                        
                        <td>{{ $batch->beginning_stock }}</td>
                        <td>{{ $batch->date_purchase_received ? \Carbon\Carbon::parse($batch->date_purchase_received)->format('m/d/Y') : '-' }}</td>
                        <td>{{ $batch->qty_invoice_receipt }}</td>
                        <td>{{ $batch->received }}</td>
                        <td>{{ $batch->total_discrepancy }}</td>
                        <td>{{ $batch->expiry_date }}</td>
                        <td>{{ $batch->lot_no }}</td>
                        <td>{{ $batch->unit ?? $med->unit }}</td>
                        <td>{{ $batch->beginning_stock + $batch->received }}</td> {{-- Beginning Stocks = a + c --}}
                        <td>{{ $batch->dispensed }}</td>
                        <td>{{ $batch->expired }}</td>
                        <td><strong>{{ $batch->ending_stock }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td>{{ $med->therapeutic_class }}</td>
                        <td>{{ $count++ }}</td>
                        <td style="text-align: left;">{{ $med->name }}</td>
                        <td colspan="11" class="text-muted">No stock records.</td>
                    </tr>
                @endforelse
            @empty
                <tr><td colspan="14" class="py-4 text-muted">No medicines in inventory.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- SIGNATURES --}}
    <div class="signatures">
        <div class="sig-box">
            <div>Prepared by:</div>
            <div class="sig-line" style="margin-top: 25px;"></div>
            <div class="sig-name">KRISHA I. ABADIANO</div>
            <div class="sig-title">Clinic Aide</div>
        </div>
        
        <div class="sig-box">
            <div>Checked and verified:</div>
            <div class="sig-line" style="margin-top: 25px;"></div>
            <div class="sig-name">MONA SUZANNE C. JAMIN, RN</div>
            <div class="sig-title">Campus Nurse</div>
        </div>
    </div>

</div>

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

<script>
    window.addEventListener('load', function () {
        setTimeout(function() { window.print(); }, 400);
    });
</script>

</body>
</html>