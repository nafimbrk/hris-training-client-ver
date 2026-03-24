<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Training Attendance - PT Pipa Mas Putih</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
            padding: 15px;
            background: white;
        }

        .header-left {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 3px;
        }

        .company-name {
            font-size: 12px;
            font-weight: bold;
        }

        .title {
            font-size: 12px;
            font-weight: bold;
            text-align: right;
        }

        .subtitle {
            font-size: 10px;
            text-align: right;
        }

        .info-section {
            margin-top: 15px;
            margin-bottom: 15px;
        }

        .info-row {
            display: flex;
            margin-bottom: 5px;
            font-size: 10px;
        }

        .info-label {
            width: 150px;
            font-weight: normal;
        }

        .info-separator {
            width: 20px;
            text-align: center;
        }

        .info-value {
            flex: 1;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .attendance-table {
            font-size: 9px;
            border: 2px solid #000;
        }

        .attendance-table th,
        .attendance-table td {
            border: 1px solid #000;
            padding: 4px 3px;
            vertical-align: middle;
        }

        .attendance-table th {
            background-color: #d9d9d9;
            font-weight: bold;
            text-align: center;
            font-size: 9px;
        }

        .attendance-table td {
            text-align: center;
        }

        .no-col {
            width: 30px;
            font-weight: bold;
        }

        .name-col {
            width: 180px;
            text-align: left !important;
            padding-left: 5px !important;
        }

        .dept-col {
            width: 120px;
        }

        .position-col {
            width: 140px;
        }

        .signature-col {
            width: 100px;
        }

        .signature-section {
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }

        .signature-block {
            width: 45%;
            text-align: center;
        }

        .signature-title {
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 50px;
        }

        .signature-name {
            font-size: 9px;
            font-weight: bold;
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 150px;
            padding-bottom: 2px;
            margin-bottom: 3px;
        }

        .signature-position {
            font-size: 8px;
        }

        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }

        @media print {
            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="header-left">FO-1415-5</div>

    <div class="header-row">
        <div class="company-name">PT PIPA MAS PUTIH</div>
        <div>
            <div class="title">DAFTAR PESERTA PELATIHAN</div>
            <div class="subtitle">(TRAINING ATTENDANCE LIST)</div>
        </div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Kelompok (Group)</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $group ?? 'PT PIPA MAS PUTIH' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tempat (Venue)</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $venue ?? '' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal (Date)</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $date ?? '' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Waktu (Time)</div>
            <div class="info-separator">:</div>
            <div class="info-value">Mulai (Start) : {{ $start_time ?? '' }} WIB &nbsp;&nbsp;&nbsp; Selesai (Finish) :
                {{ $end_time ?? '' }} WIB
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">Topik (Subject)</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $topic ?? '' }}</div>
        </div>
    </div>

    <table class="attendance-table">
        <thead>
            <tr>
                <th class="no-col">NO.</th>
                <th class="name-col">NAMA<br>(NAME)</th>
                <th class="dept-col">DEPT.</th>
                <th class="position-col">JABATAN<br>(POSITION)</th>
                <th class="signature-col">TANDA TANGAN<br>(SIGNATURE)</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($attendees) && count($attendees) > 0)
                @foreach($attendees as $index => $att)
                    @php
                        $attData = (array) $att;
                        $nama = $attData['nama_karyawan'] ?? $attData['nama_peserta'] ?? $attData['name'] ?? '';
                        $dept = $attData['department'] ?? '';
                        $jabatan = $attData['jabatan'] ?? $attData['position'] ?? '';
                    @endphp
                    <tr>
                        <td class="no-col">{{ $index + 1 }}</td>
                        <td class="name-col">{{ $nama }}</td>
                        <td class="dept-col">{{ $dept }}</td>
                        <td class="position-col">{{ $jabatan }}</td>
                        <td class="signature-col"></td>
                    </tr>
                @endforeach
            @else
                @for($i = 1; $i <= 20; $i++)
                    <tr>
                        <td class="no-col">{{ $i }}</td>
                        <td class="name-col"></td>
                        <td class="dept-col"></td>
                        <td class="position-col"></td>
                        <td class="signature-col"></td>
                    </tr>
                @endfor
            @endif
        </tbody>
    </table>

    @if(isset($remarks))
        <div style="margin-top: 15px; margin-bottom: 15px;">
            <div style="font-weight: bold; font-size: 10px; margin-bottom: 5px;">REMARKS / CATATAN:</div>
            <div style="font-size: 10px;">{{ $remarks ?? '' }}</div>
        </div>
    @endif

    <div class="signature-section">
        <div class="signature-block">
            <div class="signature-title">Sign by,<br></div>
            <div class="signature-name">{{ $prepared_by ?? '' }}</div>
            <div class="signature-position">(Instruktur / Instructor)</div>
        </div>
    </div>
</body>

</html>