<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Training Evaluation - PT Pipa Mas Putih</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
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
            margin-bottom: 15px;
        }

        .company-name {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 3px;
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

        .info-section {
            margin-top: 15px;
            margin-bottom: 15px;
        }

        .info-row {
            display: flex;
            margin-bottom: 5px;
            font-size: 9px;
        }

        .info-label {
            width: 220px;
        }

        .multilabel {
            font-size: 9px;
            line-height: 1.3;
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

        .evaluation-table {
            font-size: 8px;
            border: 2px solid #000;
        }

        .evaluation-table th,
        .evaluation-table td {
            border: 1px solid #000;
            padding: 3px 2px;
            vertical-align: middle;
        }

        .evaluation-table th {
            background-color: #d9d9d9;
            font-weight: bold;
            text-align: center;
            font-size: 8px;
            line-height: 1.2;
        }

        .evaluation-table td {
            text-align: center;
            font-size: 8px;
        }

        .no-col {
            width: 25px;
        }

        .question-col {
            text-align: left !important;
            padding-left: 5px !important;
        }

        .score-col {
            width: 40px;
        }

        .notes-section {
            margin-top: 15px;
            font-size: 9px;
        }

        .notes-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .notes-content {
            border: 1px solid #000;
            min-height: 60px;
            padding: 5px;
        }

        .signature-section {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }

        .signature-block {
            width: 45%;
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
            min-width: 180px;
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
    
    <div class="company-section">
        <div class="company-name">PT.PIPA MAS PUTIH</div>
        <div class="title">EVALUASI PELATIHAN</div>
        <div class="subtitle">TRAINING EVALUATION</div>
    </div>

    <!-- ... di dalam div.info-section ... -->

<div class="info-row">
    <div class="info-label">
        <div class="multilabel">
            Seksi / <i>Section</i>
        </div>
    </div>
    <div class="info-separator">:</div>
    <div class="info-value">{{ $section ?? '' }}</div>
</div>

{{-- ✅ TAMBAHKAN LOCATION DI SINI --}}
<div class="info-row">
    <div class="info-label">
        <div class="multilabel">
            Location
        </div>
    </div>
    <div class="info-separator">:</div>
    <div class="info-value">{{ $location ?? '-' }}</div>
</div>

<div class="info-row">
    <div class="info-label">
        <div class="multilabel">
            Dinilai tanggal / <i>Date of evaluation</i>
        </div>
    </div>
    <div class="info-separator">:</div>
    <div class="info-value">{{ $evaluation_date ?? '' }}</div>
</div>

<!-- ... lanjut kode lainnya ... -->

    <table class="evaluation-table">
        <thead>
            <tr>
                <th class="no-col">NO.</th>
                <th class="question-col">PERTANYAAN / QUESTIONS</th>
                <th class="score-col">NILAI / SCORE</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #f0f0f0;">
                <td colspan="3" style="text-align: left; padding-left: 5px; font-weight: bold;">
                    SEBELUM PELATIHAN / BEFORE TRAINING
                </td>
            </tr>
            @if(isset($before_questions) && count($before_questions) > 0)
                @foreach($before_questions as $index => $question)
                    <tr>
                        <td class="no-col">{{ $index + 1 }}</td>
                        <td class="question-col">{{ $question['subject'] ?? $question['pertanyaan'] ?? $question->subject ?? $question->pertanyaan ?? $question['question'] ?? $question->question ?? '' }}</td>
                        <td class="score-col">{{ $question['nilai'] ?? $question->nilai ?? $question['score'] ?? $question->score ?? 0 }}</td>
                    </tr>
                @endforeach
            @else
                @for($i = 1; $i <= 5; $i++)
                    <tr>
                        <td class="no-col">{{ $i }}</td>
                        <td class="question-col"></td>
                        <td class="score-col"></td>
                    </tr>
                @endfor
            @endif
            <tr style="background-color: #e0e0e0;">
                <td colspan="2" style="text-align: right; padding-right: 5px; font-weight: bold;">
                    Rata-rata / Average :
                </td>
                <td style="text-align: center; font-weight: bold;">
                    {{ $before_average ?? '' }}
                </td>
            </tr>
            <tr style="background-color: #e0e0e0;">
                <td colspan="2" style="text-align: right; padding-right: 5px; font-weight: bold;">
                    Konversi / Conversion :
                </td>
                <td style="text-align: center; font-weight: bold;">
                    {{ $before_conversion ?? '' }}
                </td>
            </tr>

            <tr style="background-color: #f0f0f0;">
                <td colspan="3" style="text-align: left; padding-left: 5px; font-weight: bold;">
                    SETELAH PELATIHAN / AFTER TRAINING
                </td>
            </tr>
            @if(isset($after_questions) && count($after_questions) > 0)
                @foreach($after_questions as $index => $question)
                    <tr>
                        <td class="no-col">{{ $index + 1 }}</td>
                        <td class="question-col">{{ $question['subject'] ?? $question['pertanyaan'] ?? $question->subject ?? $question->pertanyaan ?? $question['question'] ?? $question->question ?? '' }}</td>
                        <td class="score-col">{{ $question['nilai'] ?? $question->nilai ?? $question['score'] ?? $question->score ?? 0 }}</td>
                    </tr>
                @endforeach
            @else
                @for($i = 1; $i <= 5; $i++)
                    <tr>
                        <td class="no-col">{{ $i }}</td>
                        <td class="question-col"></td>
                        <td class="score-col"></td>
                    </tr>
                @endfor
            @endif
            <tr style="background-color: #e0e0e0;">
                <td colspan="2" style="text-align: right; padding-right: 5px; font-weight: bold;">
                    Rata-rata / Average :
                </td>
                <td style="text-align: center; font-weight: bold;">
                    {{ $after_average ?? '' }}
                </td>
            </tr>
            <tr style="background-color: #e0e0e0;">
                <td colspan="2" style="text-align: right; padding-right: 5px; font-weight: bold;">
                    Konversi / Conversion :
                </td>
                <td style="text-align: center; font-weight: bold;">
                    {{ $after_conversion ?? '' }}
                </td>
            </tr>
        </tbody>
    </table>

    <div style="font-size: 9px; margin-bottom: 10px;">
        <strong>Kesimpulan / Conclusion :</strong><br>
        Apakah Trainee perlu Training Ulang / Does the trainee need retraining : 
        <strong>{{ $need_retraining ?? '' }}</strong>
    </div>

    <div class="notes-section">
        <div class="notes-title">Catatan / Notes :</div>
        <div class="notes-content">
            {{ $notes ?? '' }}
        </div>
    </div>

    <div class="signature-section">
        <div class="signature-block" style="width: 30%;">
            <div class="signature-title">Dinilai oleh / Evaluated by</div>
            <div class="signature-name">{{ $evaluator ?? '' }}</div>
            <div class="signature-position">(Atasan Langsung / Direct Supervisor)</div>
        </div>
        <div class="signature-block" style="width: 30%;">
            <div class="signature-title">Diketahui oleh / Known by</div>
            <div class="signature-name">Irawan Firdiyanto</div>
            <div class="signature-position">(HRD Manager)</div>
        </div>
        <div class="signature-block" style="width: 30%;">
            <div class="signature-title">Disetujui oleh / Approved by</div>
            <div class="signature-name">Yessy Anggraini</div>
            <div class="signature-position">(HRD)</div>
        </div>
    </div>
</body>
</html>