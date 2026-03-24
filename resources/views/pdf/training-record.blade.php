{{-- resources/views/pdf/training-record.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Training Record - PT Pipa Mas Putih</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            color: #000;
            padding: 10px;
            background: white;
                line-height: 1.2; /* ↑ agar row lebih rapat */

        }
.record-table th,
.record-table td {
    border: 1px solid #000;
    padding: 3px 2px; /* ↓ dari 4px 3px */
    vertical-align: middle;
    height: 18px;     /* ✅ Fixed height per row */
}
        .header-section {
            margin-bottom: 10px;
        }

        .header-left {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .company-name {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .title {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }

        .employee-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .info-left,
        .info-right {
            width: 48%;
        }

        .info-row {
            display: flex;
            margin-bottom: 2px;
            font-size: 9px;
        }

        .info-label {
            width: 120px;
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
            margin-bottom: 10px;
        }

        .record-table {
            font-size: 9px;
            border: 2px solid #000;
        }

        .record-table th,
        .record-table td {
            border: 1px solid #000;
            padding: 4px 3px;
            vertical-align: middle;
        }

        .record-table th {
            background-color: #d9d9d9;
            font-weight: bold;
            text-align: center;
            font-size: 9px;
        }

        .record-table td {
            text-align: center;
            font-size: 8px;
        }

        .no-col {
            width: 30px;
        }

        .program-col {
            width: 80px;
        }

        .date-col {
            width: 70px;
        }

        .description-col {
            text-align: left !important;
            padding-left: 5px !important;
        }

        .instructor-col {
            width: 100px;
        }

        .remarks-col {
            width: 100px;
        }

        .signature-section {
            margin-top: 10px;
            padding-top: 5px;
            text-align: right;
        }

        .signature-box {
            text-align: center;
            width: 200px;
            display: inline-block;
        }

        .signature-label {
            font-size: 9px;
            margin-bottom: 25px;
        }

        .signature-name {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .signature-title {
            font-size: 9px;
        }

        @page {
            size: A4 portrait;
            margin: 10mm 10mm 10mm 10mm; 
        }

        @media print {
            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>
    @php
        $recordsPerPage = $records_per_page ?? 20;
    $totalRecords = isset($training_records) ? count($training_records) : 0;
    $totalPages = (int) max(1, ceil($totalRecords / $recordsPerPage)); // ← tambah (int)
    $isMultiPage = $totalRecords > $recordsPerPage;

    //     dd([
    //     'totalRecords' => $totalRecords,
    //     'recordsPerPage' => $recordsPerPage,
    //     'totalPages' => $totalPages,
    //     'isMultiPage' => $isMultiPage,
    // ]);
    @endphp

    @if ($isMultiPage)
        {{-- Multi-page mode --}}
        @for ($page = 0; $page < $totalPages; $page++)
            @php
                $pageStart = $page * $recordsPerPage;
                $pageRecords = array_slice($training_records, $pageStart, $recordsPerPage);
                $pageNo = $page + 1;
                $isLastPage = $page === $totalPages - 1;
            @endphp

            {{-- Header --}}
            <div class="header-section">
                <div class="header-left">FO-1416-2</div>
                <div class="company-name">PT PIPA MAS PUTIH</div>
            </div>

            <div class="title">TRAINING RECORDS</div>

            <div class="employee-info">
    <div class="info-left">
        <div class="info-row">
            <div class="info-label">NAME</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $employee_name ?? '' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">I.D. NO.</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $employee_id ?? '' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">POSITION</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $position ?? '' }}</div>
        </div>
    </div>
    <div class="info-right">
        <div class="info-row">
            <div class="info-label">PAGE NO.</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $pageNo }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">DEPARTMENT</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $department ?? '' }}</div>
        </div>
        {{-- ✅ TAMBAHKAN LOCATION DI SINI --}}
        <div class="info-row">
            <div class="info-label">LOCATION</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $record->karyawan?->lok ?? '-' }}</div>
        </div>
    </div>
</div>

            {{-- Table --}}
            <table class="record-table">
                <thead>
                    <tr>
                        <th class="no-col">NO.</th>
                        <th class="program-col">Training<br>Program No.</th>
                        <th class="date-col">DATE</th>
                        <th class="description-col">DESCRIPTION OF TRAINING</th>
                        <th class="instructor-col">INSTRUCTURE</th>
                        <th class="remarks-col">REMARKS<br>(INTERNAL / EKSTERNAL)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pageRecords as $index => $record)
                        <tr>
                            <td class="no-col">{{ $pageStart + $index + 1 }}</td>
                            <td class="program-col">{{ $record['program_no'] ?? '' }}</td>
                            <td class="date-col">
                                {{ isset($record['date']) && $record['date'] ? date('d/m/Y', strtotime($record['date'])) : '' }}
                            </td>
                            <td class="description-col">{{ $record['title'] ?? '' }}</td>
                            <td class="instructor-col">{{ $record['instructor'] ?? '' }}</td>
                            <td class="remarks-col">{{ $record['type'] ?? '' }}</td>
                        </tr>
                    @endforeach

                    {{-- Fill empty rows --}}
                    @php
                        $fillCount = $isLastPage
                            ? min(5, $recordsPerPage - count($pageRecords))
                            : $recordsPerPage - count($pageRecords);
                    @endphp
                    @for ($i = count($pageRecords); $i < count($pageRecords) + $fillCount; $i++)
                        <tr>
                            <td class="no-col">{{ $pageStart + $i + 1 }}</td>
                            <td class="program-col"></td>
                            <td class="date-col"></td>
                            <td class="description-col"></td>
                            <td class="instructor-col"></td>
                            <td class="remarks-col"></td>
                        </tr>
                    @endfor
                </tbody>
            </table>

            {{-- Signature --}}
            <div class="signature-section">
                <div class="signature-box">
                    <div class="signature-label">Sign by</div>
                    <div class="signature-name">IRAWAN FIRDIYANTO</div>
                    <div class="signature-title">HRD Manager</div>
                </div>
            </div>

            {{-- Page break HANYA jika BUKAN halaman terakhir --}}
            @if (!$isLastPage)
                <div style="page-break-after: always;"></div>
            @endif
        @endfor
    @else
        {{-- Single page mode (sama seperti sebelumnya) --}}
        <div class="header-section">
            <div class="header-left">FO-1416-2</div>
            <div class="company-name">PT PIPA MAS PUTIH</div>
        </div>

        <div class="title">TRAINING RECORDS</div>

        <div class="employee-info">
    <div class="info-left">
        <div class="info-row">
            <div class="info-label">NAME</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $employee_name ?? '' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">I.D. NO.</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $employee_id ?? '' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">POSITION</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $position ?? '' }}</div>
        </div>
    </div>
    <div class="info-right">
        <div class="info-row">
            <div class="info-label">PAGE NO.</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $page_no ?? '1' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">DEPARTMENT</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $department ?? '' }}</div>
        </div>
        {{-- ✅ TAMBAHKAN LOCATION DI SINI --}}
        <div class="info-row">
            <div class="info-label">LOCATION</div>
            <div class="info-separator">:</div>
            <div class="info-value">{{ $record->karyawan?->lok ?? '-' }}</div>
        </div>
    </div>
</div>

        <table class="record-table">
            <thead>
                <tr>
                    <th class="no-col">NO.</th>
                    <th class="program-col">Training<br>Program No.</th>
                    <th class="date-col">DATE</th>
                    <th class="description-col">DESCRIPTION OF TRAINING</th>
                    <th class="instructor-col">INSTRUCTURE</th>
                    <th class="remarks-col">REMARKS<br>(INTERNAL / EKSTERNAL)</th>
                </tr>
            </thead>
            <tbody>
                @if (isset($training_records) && count($training_records) > 0)
                    @foreach ($training_records as $index => $record)
                        <tr>
                            <td class="no-col">{{ $start_no ?? $index + 1 }}</td>
                            <td class="program-col">{{ $record->program_no ?? ($record['program_no'] ?? '') }}</td>
                            <td class="date-col">
                                {{ isset($record->date) || isset($record['date']) ? date('d/m/Y', strtotime($record->date ?? $record['date'])) : '' }}
                            </td>
                            <td class="description-col">
                                {{ $record->title ?? ($record['title'] ?? ($record->description ?? '')) }}</td>
                            <td class="instructor-col">{{ $record->instructor ?? ($record['instructor'] ?? '') }}</td>
                            <td class="remarks-col">{{ $record->type ?? ($record['type'] ?? '') }}</td>
                        </tr>
                    @endforeach
                    @for ($i = count($training_records) + 1; $i <= 20; $i++)
                        <tr>
                            <td class="no-col">{{ $i }}</td>
                            <td class="program-col"></td>
                            <td class="date-col"></td>
                            <td class="description-col"></td>
                            <td class="instructor-col"></td>
                            <td class="remarks-col"></td>
                        </tr>
                    @endfor
                @else
                    @for ($i = 1; $i <= 20; $i++)
                        <tr>
                            <td class="no-col">{{ $i }}</td>
                            <td class="program-col"></td>
                            <td class="date-col"></td>
                            <td class="description-col"></td>
                            <td class="instructor-col"></td>
                            <td class="remarks-col"></td>
                        </tr>
                    @endfor
                @endif
            </tbody>
        </table>

        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-label">Sign by</div>
                <div class="signature-name">IRAWAN FIRDIYANTO</div>
                <div class="signature-title">HRD Manager</div>
            </div>
        </div>
    @endif
</body>

</html>
