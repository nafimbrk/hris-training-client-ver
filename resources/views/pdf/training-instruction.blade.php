<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Training Instruction - PT Pipa Mas Putih</title>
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
            margin-bottom: 5px;
        }

        .company-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .title {
            font-size: 12px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 11px;
            font-weight: bold;
            color: #333;
        }

        .content-section {
            margin-bottom: 15px;
        }

        .section-row {
            display: flex;
            margin-bottom: 8px;
            align-items: flex-start;
        }

        .section-number {
            width: 35px;
            font-size: 10px;
            font-weight: bold;
        }

        .section-label {
            width: 200px;
            font-size: 10px;
        }

        .section-separator {
            width: 20px;
            text-align: center;
            font-size: 10px;
        }

        .section-value {
            flex: 1;
            font-size: 10px;
            font-weight: bold;
        }

        .multilabel {
            font-size: 9px;
            line-height: 1.4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .participant-table {
            font-size: 9px;
            border: 2px solid #000;
        }

        .participant-table th,
        .participant-table td {
            border: 1px solid #000;
            padding: 4px 3px;
            vertical-align: middle;
        }

        .participant-table th {
            background-color: #d9d9d9;
            font-weight: bold;
            text-align: center;
            font-size: 9px;
        }

        .participant-table td {
            text-align: center;
            font-size: 9px;
        }

        .no-col {
            width: 30px;
        }

        .name-col {
            width: 180px;
            text-align: left !important;
            padding-left: 5px !important;
        }

        .dept-col {
            width: 100px;
        }

        .position-col {
            width: 140px;
        }

        .signature-col {
            width: 100px;
        }

        .equipment-table {
            font-size: 9px;
            border: 2px solid #000;
            margin-top: 10px;
        }

        .equipment-table th,
        .equipment-table td {
            border: 1px solid #000;
            padding: 4px 3px;
        }

        .equipment-table th {
            background-color: #d9d9d9;
            font-weight: bold;
            text-align: center;
        }

        .equipment-table td {
            text-align: center;
        }

        .equipment-no {
            width: 30px;
        }

        .equipment-name {
            width: 200px;
            text-align: left !important;
            padding-left: 5px !important;
        }

        .equipment-qty {
            width: 80px;
        }

        .signature-section {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .signature-block {
            width: 30%;
            text-align: center;
        }

        .signature-title {
            font-size: 9px;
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
    <div class="header-left">FO-1414-1</div>

    <div class="company-section">
        <div class="company-name">PT PIPA MAS PUTIH</div>
        <div class="title">INSTRUKSI MENGIKUTI PELATIHAN</div>
        <div class="subtitle">INSTRUCTION TO FOLLOW A TRAINING</div>
    </div>

    <div class="content-section">
        <div class="section-row">
            <div class="section-number">01.</div>
            <div class="section-label">
                <div class="multilabel">
                    Judul Pelatihan<br>
                    <i>Title of Training</i>
                </div>
            </div>
            <div class="section-separator">:</div>
            <div class="section-value">{{ $training_title ?? '' }}</div>
        </div>

        <div class="section-row">
            <div class="section-number">02.</div>
            <div class="section-label">
                <div class="multilabel">
                    Tujuan<br>
                    <i>Purpose</i>
                </div>
            </div>
            <div class="section-separator">:</div>
            <div class="section-value">{{ $purpose ?? '' }}</div>
        </div>

        <div class="section-row">
            <div class="section-number">03.</div>
            <div class="section-label">
                <div class="multilabel">
                    Tanggal<br>
                    <i>Date</i>
                </div>
            </div>
            <div class="section-separator">:</div>
            <div class="section-value">{{ $date ?? '' }}</div>
        </div>

        <div class="section-row">
            <div class="section-number">04.</div>
            <div class="section-label">
                <div class="multilabel">
                    Waktu<br>
                    <i>Time</i>
                </div>
            </div>
            <div class="section-separator">:</div>
            <div class="section-value">{{ $start_time ?? '' }} - {{ $end_time ?? '' }} WIB</div>
        </div>

        <div class="section-row">
            <div class="section-number">05.</div>
            <div class="section-label">
                <div class="multilabel">
                    Instruktur<br>
                    <i>Instructor</i>
                </div>
            </div>
            <div class="section-separator">:</div>
            <div class="section-value">{{ $instructor ?? '' }}</div>
        </div>

        <div class="section-row">
            <div class="section-number">06.</div>
            <div class="section-label">
                <div class="multilabel">
                    Tempat<br>
                    <i>Venue</i>
                </div>
            </div>
            <div class="section-separator">:</div>
            <div class="section-value">{{ $venue ?? '' }}</div>
        </div>
    </div>

    <div class="section-row" style="margin-bottom: 5px;">
        <div class="section-number">07.</div>
        <div class="section-label">
            <div class="multilabel">
                Daftar Peserta<br>
                <i>List of Participants</i>
            </div>
        </div>
        <div class="section-separator">:</div>
    </div>

    <table class="participant-table">
        <thead>
            <tr>
                <th class="no-col">NO.</th>
                <th class="name-col">NAMA<br>(NAME)</th>
                <th class="dept-col">DEPT.</th>
                <th class="position-col">JABATAN<br>(POSITION)</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($participants) && count($participants) > 0)
                @foreach($participants as $index => $participant)
                    @php
                        $participant = (array) $participant;
                        $nama = $participant['nama_karyawan'] ?? $participant['nama_peserta'] ?? $participant['name'] ?? '';
                        $dept = $participant['department'] ?? '';
                        $jabatan = $participant['jabatan'] ?? $participant['position'] ?? '';
                    @endphp
                    <tr>
                        <td class="no-col">{{ $index + 1 }}</td>
                        <td class="name-col">{{ $nama }}</td>
                        <td class="dept-col">{{ $dept }}</td>
                        <td class="position-col">{{ $jabatan }}</td>
                    </tr>
                @endforeach
            @else
                @for($i = 1; $i <= 15; $i++)
                    <tr>
                        <td class="no-col">{{ $i }}</td>
                        <td class="name-col"></td>
                        <td class="dept-col"></td>
                        <td class="position-col"></td>
                    </tr>
                @endfor
            @endif
        </tbody>
    </table>

    <div class="section-row" style="margin-top: 15px; margin-bottom: 5px;">
        <div class="section-number">08.</div>
        <div class="section-label">
            <div class="multilabel">
                Peralatan & Perlengkapan<br>
                <i>Equipment & Tools</i>
            </div>
        </div>
        <div class="section-separator">:</div>
    </div>

    <table class="equipment-table">
        <thead>
            <tr>
                <th class="equipment-no">NO.</th>
                <th class="equipment-name">NAMA PERALATAN<br>(EQUIPMENT NAME)</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($equipment) && count($equipment) > 0)
                @foreach($equipment as $index => $item)
                    <tr>
                        <td class="equipment-no">{{ $index + 1 }}</td>
                        <td class="equipment-name">{{ $item->name ?? $item['name'] ?? $item }}</td>
                    </tr>
                @endforeach
            @else
                @for($i = 1; $i <= 10; $i++)
                    <tr>
                        <td class="equipment-no">{{ $i }}</td>
                        <td class="equipment-name"></td>
                    </tr>
                @endfor
            @endif
        </tbody>
    </table>

    <div class="signature-section">
        <div class="signature-block">
            <div class="signature-title">Dipersiapkan oleh,<br>(Prepared by,)</div>
            <div class="signature-name">Yessy Anggraini</div>
            <div class="signature-position">(HRD Staff)</div>
        </div>
        <div class="signature-block">
            <div class="signature-title">Disetujui oleh,<br>(Approved by,)</div>
            <div class="signature-name">Tohap Sirait</div>
            <div class="signature-position">(Plant Manager)</div>
        </div>
    </div>
</body>

</html>