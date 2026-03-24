<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Training Program - PT Pipa Mas Putih</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 6px;
            color: #000;
            padding: 2px;
            background: white;
        }

        .header {
            margin-bottom: 2px;
        }

        .header-left {
            float: left;
            width: 50%;
        }

        .header-left p {
            font-size: 8px;
            font-weight: bold;
            margin: 0;
            line-height: 1.2;
        }

        .header-center {
            text-align: center;
            margin-bottom: 5px;
            clear: both;
            padding-top: 3px;
        }

        .header-center h1 {
            font-size: 10px;
            font-weight: bold;
            margin: 0;
            margin-bottom: 1px;
        }

        .header-center h2 {
            font-size: 8px;
            font-weight: bold;
            margin: 0;
        }

        .date-section {
            margin-bottom: 5px;
            font-size: 7px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .main-table {
            font-size: 6px;
            border: 1px solid #000;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 1px 0;
            text-align: center;
            vertical-align: middle;
        }

        .main-table th {
            background-color: #ffffff;
            font-weight: bold;
            font-size: 5px;
            line-height: 1;
            padding: 1px 0 !important;
        }

        .main-table td.no-cell {
            text-align: center;
            font-weight: bold;
            width: 12px;
            font-size: 6px;
        }

        .week-cell {
            padding: 0 !important;
            font-size: 5px !important;
            width: 7px !important;
            height: 30px;
            vertical-align: middle;
        }

        .week-header {
            font-size: 5px !important;
            padding: 1px 0 !important;
            width: 7px !important;
        }

        .main-table td.title-cell {
            text-align: left;
            padding-left: 2px;
            padding-right: 2px;
            font-size: 6px;
            width: 90px;
            line-height: 1.2;
        }

        .main-table td.dept-cell {
            width: 25px;
            font-size: 5px;
        }

        .main-table td.type-cell {
            width: 35px;
            font-size: 5px;
        }

        .main-table td.loc-cell {
            width: 18px;
            font-size: 5px;
        }

        .month-header {
            font-size: 5px !important;
            font-weight: bold !important;
            padding: 1px 0 !important;
        }

        .eval-cell {
            width: 35px;
            font-size: 5px;
            padding: 1px 0 !important;
        }

        .remarks-cell {
            width: 35px;
            font-size: 5px;
            padding: 1px 0 !important;
        }

        .prgno-cell {
            width: 18px;
            font-size: 5px;
            font-weight: bold;
        }

        .training-date-cell {
            width: 45px;
            font-size: 5px;
            text-align: left;
            padding: 1px 0 !important;
            line-height: 1.1;
        }

        /* Status box styles - colored boxes with text */
        .status-item {
            display: inline-block;
            width: 6px;
            height: 6px;
            line-height: 6px;
            text-align: center;
            font-size: 4px;
            font-weight: bold;
            color: #000;
            margin-right: 0;
            margin-bottom: 0;
        }

        .status-red {
            background-color: #ff0000;
        }

        .status-yellow {
            background-color: #ffff00;
        }

        .status-green {
            background-color: #00ff00;
        }

        /* Legend styles */
        .legend-section {
            margin-top: 8px;
            margin-bottom: 10px;
            font-size: 7px;
        }

        .legend-table {
            border: none;
            width: auto;
        }

        .legend-table td {
            border: none;
            padding: 2px 5px;
            text-align: left;
        }

        .legend-box {
            width: 6px;
            height: 6px;
            display: inline-block;
            margin-right: 3px;
            vertical-align: middle;
        }

        .legend-red {
            background-color: #ff0000;
        }

        .legend-yellow {
            background-color: #ffff00;
        }

        .legend-green {
            background-color: #00ff00;
        }

        /* Signature section */
        .signature-section {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }

        .signature-block {
            width: 45%;
            text-align: center;
        }

        .signature-block .title {
            font-size: 8px;
            font-weight: normal;
            margin-bottom: 35px;
        }

        .signature-block .name {
            font-size: 8px;
            font-weight: bold;
            margin-top: 5px;
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 200px;
            padding-bottom: 2px;
        }

        .signature-block .position {
            font-size: 7px;
            margin-top: 2px;
        }

        @page {
            size: A4 landscape;
            margin: 2mm 2mm 2mm 2mm;
        }

        @media print {
            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="header-left">
            <p>FO-1412-4</p>
            <p>PT PIPA MAS PUTIH</p>
        </div>
    </div>

    <div class="header-center">
        <h1>TRAINING PROGRAM</h1>
        <h2>YEAR : {{ $year }}</h2>
    </div>

    <div class="date-section">
        DATE &nbsp;&nbsp;: {{ $date }}
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th rowspan="3" style="width: 12px;">NO.</th>
                <th rowspan="3" style="width: 90px;">TRAINING TITLE</th>
                <th rowspan="3" style="width: 25px;">DEPT.</th>
                <th rowspan="3" style="width: 35px;">TYPE INT/EKS</th>
                <th rowspan="3" style="width: 18px;">LOC.</th>

                <!-- Month headers -->
                <th colspan="4" class="month-header">JAN</th>
                <th colspan="4" class="month-header">FEB</th>
                <th colspan="4" class="month-header">MAR</th>
                <th colspan="4" class="month-header">APR</th>
                <th colspan="4" class="month-header">MEI</th>
                <th colspan="4" class="month-header">JUN</th>
                <th colspan="4" class="month-header">JUL</th>
                <th colspan="4" class="month-header">AGT</th>
                <th colspan="4" class="month-header">SEP</th>
                <th colspan="4" class="month-header">OKT</th>
                <th colspan="4" class="month-header">NOV</th>
                <th colspan="4" class="month-header">DES</th>

                <th rowspan="3" style="width: 45px;">TRAINING DATE</th>
                <th rowspan="2" style="width: 35px;">TRAINING EVALUATION</th>
                <th rowspan="3" style="width: 35px;">REMARKS</th>
                <th rowspan="3" style="width: 18px;">TRG.<br>PRG<br>NO</th>
            </tr>
            <tr>
                <!-- Week numbers for all 12 months -->
                @for ($m = 1; $m <= 12; $m++)
                    <th class="week-header">1</th>
                    <th class="week-header">2</th>
                    <th class="week-header">3</th>
                    <th class="week-header">4</th>
                @endfor
            </tr>
            <tr>
                <!-- Empty cells for weeks (already covered by rowspan) -->
                @for ($m = 1; $m <= 12; $m++)
                    <td class="week-header" style="border-top: none;"></td>
                    <td class="week-header" style="border-top: none;"></td>
                    <td class="week-header" style="border-top: none;"></td>
                    <td class="week-header" style="border-top: none;"></td>
                @endfor
                <th style="width: 35px; font-size: 5px;">DATE</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($programs as $index => $program)
                        <tr>
                            <td class="no-cell">{{ $index + 1 }}</td>
                            <td class="title-cell">{{ $program->training_title }}</td>
                            <td class="dept-cell">{{ $program->department }}</td>
                            <td class="type-cell">{{ $program->type }}</td>
                            <td class="loc-cell">{{ $program->location }}</td>

                            <?php
                // Collect all training dates with their statuses
                $trainings = [];
                if ($program->training_date) {
                    $trainings[] = [
                        'date' => $program->training_date,
                        'month' => date('n', strtotime($program->training_date)),
                        'day' => date('j', strtotime($program->training_date)),
                        'week' => min(ceil(date('j', strtotime($program->training_date)) / 7), 4),
                        'status' => $program->training_status ?? 'P'
                    ];
                }
                if ($program->training_date_2) {
                    $trainings[] = [
                        'date' => $program->training_date_2,
                        'month' => date('n', strtotime($program->training_date_2)),
                        'day' => date('j', strtotime($program->training_date_2)),
                        'week' => min(ceil(date('j', strtotime($program->training_date_2)) / 7), 4),
                        'status' => $program->training_status_2 ?? 'P'
                    ];
                }
                if ($program->training_date_3) {
                    $trainings[] = [
                        'date' => $program->training_date_3,
                        'month' => date('n', strtotime($program->training_date_3)),
                        'day' => date('j', strtotime($program->training_date_3)),
                        'week' => min(ceil(date('j', strtotime($program->training_date_3)) / 7), 4),
                        'status' => $program->training_status_3 ?? 'P'
                    ];
                }
                if ($program->training_date_4) {
                    $trainings[] = [
                        'date' => $program->training_date_4,
                        'month' => date('n', strtotime($program->training_date_4)),
                        'day' => date('j', strtotime($program->training_date_4)),
                        'week' => min(ceil(date('j', strtotime($program->training_date_4)) / 7), 4),
                        'status' => $program->training_status_4 ?? 'P'
                    ];
                }
                if ($program->training_date_5) {
                    $trainings[] = [
                        'date' => $program->training_date_5,
                        'month' => date('n', strtotime($program->training_date_5)),
                        'day' => date('j', strtotime($program->training_date_5)),
                        'week' => min(ceil(date('j', strtotime($program->training_date_5)) / 7), 4),
                        'status' => $program->training_status_5 ?? 'P'
                    ];
                }

                $evaluationMonth = $program->evaluation_date ? date('n', strtotime($program->evaluation_date)) : null;
                                                                                ?>

                            @for ($m = 1; $m <= 12; $m++)
                                @for ($w = 1; $w <= 4; $w++)
                                    <td class="week-cell">
                                        @foreach ($trainings as $training)
                                            @if ($training['month'] == $m && $training['week'] == $w)
                                                @php
                                                    $statusClass = '';
                                                    if ($training['status'] == 'P') {
                                                        $statusClass = 'status-red';
                                                    } elseif ($training['status'] == 'R') {
                                                        $statusClass = 'status-yellow';
                                                    } elseif ($training['status'] == 'A') {
                                                        $statusClass = 'status-green';
                                                    }
                                                @endphp
                                                <div class="status-item {{ $statusClass }}">{{ $training['status'] }}</div>
                                            @endif
                                        @endforeach
                                    </td>
                                @endfor
                            @endfor

                            <td class="training-date-cell">
                                @if ($program->training_date)
                                    <div>{{ date('d/m/Y', strtotime($program->training_date)) }}
                                        ({{ $program->training_status ?? 'P' }})</div>
                                @endif
                                
                            </td>

                            <td class="eval-cell">
                                @if ($program->evaluation_date)
                                    {{ date('d/m/Y', strtotime($program->evaluation_date)) }}
                                @else

                                @endif
                            </td>

                            <td class="remarks-cell">{{ $program->remarks ?? '' }}</td>
                            <td class="prgno-cell">{{ $index + 1 }}</td>
                        </tr>
            @endforeach
        </tbody>
    </table>

    <div class="legend-section">
        <table class="legend-table">
            <tr>
                <td style="font-weight: bold;">LEGEND:</td>
                <td><span class="legend-box legend-red"></span> PLAN</td>
                <td style="width: 20px;"></td>
                <td><span class="legend-box legend-yellow"></span> RESCHEDULE</td>
                <td style="width: 20px;"></td>
                <td><span class="legend-box legend-green"></span> ACTUAL</td>
            </tr>
        </table>
    </div>

    <div class="signature-section">
        <div class="signature-block">
            <div class="title">Prepared by,</div>
            <div class="name">{{ $prepared_by ?? 'DWIJ JAYANTI SETYOWATI' }}</div>
            <div class="position">( HRD Supervisor )</div>
        </div>
        <div class="signature-block">
            <div class="title">Approved by,</div>
            <div class="name">{{ $approved_by ?? 'IRAWAN ERDIYANTO' }}</div>
            <div class="position">( HRD Manager )</div>
        </div>
    </div>
</body>

</html>