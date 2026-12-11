<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Records — {{ $patient->full_name }}</title>
    <style>
        /* ========== PAGE SETUP (PORTRAIT A4) ========== */
        @page {
            size: A4 portrait;
            margin: 10mm 12mm 14mm 12mm;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5px;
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
            border: 1px dashed #ccc; /* Screen visual guide */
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

        .header-left { display: flex; align-items: center; gap: 15px; }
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
            margin: 10px 0 15px 0;
        }
        .title-block .center-name {
            font-size: 11px;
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

        /* ========== FORM FIELDS ========== */
        .field-row {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            margin-bottom: 6px;
            font-size: 10.5px;
        }
        .field-row .field {
            display: flex;
            align-items: flex-end;
            flex: 1;
            gap: 4px;
            min-width: 0;
        }
        .field-row .field .label { font-weight: bold; white-space: nowrap; }
        .field-row .field .value {
            flex: 1;
            border-bottom: 1px solid #000;
            padding: 0 2px 1px 2px;
            min-height: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .field-row .field.short   { flex: 0 0 90px; }
        .field-row .field.medium  { flex: 0 0 140px; }

        /* ========== SECTION HEADERS ========== */
        .section-header {
            font-weight: bold;
            color: #1a5c1a;
            text-transform: uppercase;
            margin: 10px 0 4px 0;
            font-size: 10.5px;
            letter-spacing: 0.5px;
        }

        /* ========== VITALS GRID ========== */
        .vitals-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 5px 20px;
            margin-bottom: 6px;
        }
        .vitals-grid .field {
            display: flex;
            align-items: flex-end;
            gap: 4px;
        }
        .vitals-grid .field .label { font-weight: bold; white-space: nowrap; }
        .vitals-grid .field .value {
            flex: 1;
            border-bottom: 1px solid #000;
            padding: 0 2px 1px 2px;
            min-height: 14px;
        }

        /* ========== SOAP TABLE ========== */
        table.soap {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            table-layout: fixed;
            margin-bottom: 25px; /* Space between records */
        }
        table.soap th, table.soap td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
            font-size: 10.5px;
            word-wrap: break-word;
        }
        table.soap thead th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        table.soap .col-date { width: 18%; text-align: center; }
        table.soap .col-soap { width: 82%; }

        table.soap td.empty-cell {
            height: 22px;
            color: transparent;
        }

        .soap-line {
            margin-bottom: 6px;
            line-height: 1.35;
        }
        .soap-line .soap-label {
            font-weight: bold;
            color: #1a5c1a;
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
        .footer-table { width: 100%; border-collapse: collapse; }
        .footer-table td { vertical-align: middle; padding: 0; color: #fff; }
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
                height: 100vh;
            }
            .no-print { display: none !important; }
            .content-wrapper {
                border: none;
                padding: 0;
            }
            table.soap thead { display: table-header-group; }
            table.soap tr    { page-break-inside: avoid; }
        }

        /* ========== SCREEN ONLY STYLES ========== */
        @media screen {
            body { padding: 20px; background: #525659; }
            .content-wrapper { background: #fff; padding: 40px; margin: 0 auto; max-width: 210mm; box-shadow: 0 0 10px rgba(0,0,0,0.5); }
            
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

{{-- SCREEN-ONLY TOOLBAR --}}
<div class="toolbar no-print">
    <button onclick="window.print()">🖨️ Print Record</button>
    <button class="secondary" onclick="window.close()">Close</button>
</div>

<!-- WRAPPER: Holds content -->
<div class="content-wrapper">

    {{-- HEADER --}}
    <div class="header">
        <div class="header-left">
            <img src="{{ asset('images/logo.png') }}" alt="NWSSU Logo">
        </div>
        <div class="header-right">
            <div><span class="label">Doc. Code:</span> UMC-QF-02</div>
            <div><span class="label">Revision No.:</span> 01</div>
            <div><span class="label">Effective Date:</span> March 21, 2023</div>
        </div>
    </div>

    {{-- TITLE --}}
    <div class="title-block">
        <div class="center-name">CAMPUS CLINIC</div>
        <div class="report-title">MEDICAL RECORD</div>
    </div>

    {{-- PATIENT INFO --}}
    @php
        $p = $patient;
        // Get the latest record to display the most recent vitals at the top
        $latestRecord = $patient->medicalRecords->first();
    @endphp

    <div class="field-row">
        <div class="field">
            <span class="label">Name:</span>
            <span class="value">{{ $p->full_name }}</span>
        </div>
        <div class="field short">
            <span class="label">Age:</span>
            <span class="value">{{ $p->birthdate ? \Carbon\Carbon::parse($p->birthdate)->age : '' }}</span>
        </div>
        <div class="field short">
            <span class="label">Sex:</span>
            <span class="value">{{ ucfirst($p->sex ?? '') }}</span>
        </div>
    </div>

    <div class="field-row">
        <div class="field">
            <span class="label">Date of Birth:</span>
            <span class="value">{{ $p->birthdate ? \Carbon\Carbon::parse($p->birthdate)->format('F d, Y') : '' }}</span>
        </div>
        <div class="field medium">
            <span class="label">Status:</span>
            <span class="value">{{ $p->type === 'student' ? $p->year : $p->work_status }}</span>
        </div>
        <div class="field medium">
            <span class="label">Course:</span>
            <span class="value">{{ $p->type === 'student' ? $p->program : $p->department }}</span>
        </div>
    </div>

    <div class="field-row">
        <div class="field">
            <span class="label">Address:</span>
            <span class="value">{{ $p->address }}</span>
        </div>
    </div>

    {{-- VITAL SIGNS (From the most recent visit) --}}
    <div class="section-header">Vital Signs @if($latestRecord) (As of {{ \Carbon\Carbon::parse($latestRecord->visit_date)->format('M d, Y') }}) @endif</div>
    <div class="vitals-grid">
        <div class="field">
            <span class="label">BP:</span>
            <span class="value">{{ $latestRecord->blood_pressure ?? '' }}</span>
        </div>
        <div class="field">
            <span class="label">PR:</span>
            <span class="value">{{ $latestRecord->pulse_rate ?? '' }}</span>
        </div>
        <div class="field">
            <span class="label">Blood Type:</span>
            <span class="value">{{ $p->blood_type ?? '' }}</span>
        </div>
        <div class="field">
            <span class="label">Temp:</span>
            <span class="value">{{ $latestRecord->temperature ?? '' }}</span>
        </div>
        <div class="field">
            <span class="label">RR:</span>
            <span class="value">{{ $latestRecord->respiratory_rate ?? '' }}</span>
        </div>
        <div class="field">
            <span class="label">Height:</span>
            <span class="value">{{ $latestRecord->height ?? '' }}</span>
        </div>
        <div class="field">
            <span class="label">Weight:</span>
            <span class="value">{{ $latestRecord->weight ?? '' }}</span>
        </div>
    </div>

    {{-- LOOP THROUGH ALL SOAP RECORDS --}}
    <table class="soap">
        <thead>
            <tr>
                <th class="col-date">DATE</th>
                <th class="col-soap">SOAP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patient->medicalRecords as $record)
                <tr>
                    <td class="col-date">
                        {{ \Carbon\Carbon::parse($record->visit_date)->format('m/d/Y') }}
                    </td>
                    <td>
                        <div class="soap-line">
                            <span class="soap-label">Subjective:</span>
                            {{ $record->complaint ?? '—' }}
                        </div>
                        <div class="soap-line">
                            <span class="soap-label">Objective:</span>
                            BP: {{ $record->blood_pressure ?? '—' }},
                            Temp: {{ $record->temperature ?? '—' }},
                            PR: {{ $record->pulse_rate ?? '—' }},
                            RR: {{ $record->respiratory_rate ?? '—' }}
                        </div>
                        <div class="soap-line">
                            <span class="soap-label">Assessment:</span>
                            {{ $record->diagnosis ?? '—' }}
                        </div>
                        <div class="soap-line">
                            <span class="soap-label">Plan:</span>
                            {{ $record->treatment ?? '—' }}
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="text-align: center; padding: 20px; font-style: italic; color: #666;">
                        No medical records found for this patient.
                    </td>
                </tr>
            @endforelse

            {{-- Pad with 5 empty rows for future visits --}}
            @for($i = 0; $i < 5; $i++)
                <tr>
                    <td class="col-date empty-cell">&nbsp;</td>
                    <td class="empty-cell">&nbsp;</td>
                </tr>
            @endfor
        </tbody>
    </table>

</div> <!-- END OF CONTENT WRAPPER -->

{{-- STICKY FOOTER --}}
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