<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TrainingEvaluationExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $evaluation;

    public function __construct($evaluation)
    {
        $this->evaluation = $evaluation;
    }

    public function array(): array
    {
        $data = [];

        // FO number
        $data[] = ['FO-1415-5', '', '', '', '', '', '', '', ''];

        // Header
        $data[] = ['PT.PIPA MAS PUTIH', '', '', '', '', '', '', '', ''];
        $data[] = ['EVALUASI PELATIHAN', '', '', '', '', '', '', '', ''];
        $data[] = ['TRAINING EVALUATION', '', '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];

        // Info section
        $data[] = ['Nama peserta pelatihan / Name of trainee', '', '', ':', $this->evaluation->nama_peserta ?? $this->evaluation->nama_penilai ?? '', '', '', ''];
        $data[] = ['Jabatan / Title', '', '', ':', $this->evaluation->jabatan_peserta ?? $this->evaluation->jabatan ?? '', '', '', ''];
        $data[] = ['Departemen / Department', '', '', ':', $this->evaluation->departemen_peserta ?? $this->evaluation->departemen ?? '', '', '', ''];
        $data[] = ['Seksi / Section', '', '', ':', $this->evaluation->seksi_peserta ?? $this->evaluation->seksi ?? '', '', '', ''];

        // ✅ TAMBAHKAN LOCATION DI SINI
        $location = $this->evaluation->peserta?->lok ?? '-';
        $data[] = ['Location', '', '', ':', $location, '', '', '', ''];

        $data[] = ['Dinilai tanggal / Date of evaluation', '', '', ':', now()->format('d/m/Y'), '', '', ''];
        $data[] = ['Judul pelatihan / Title training', '', '', ':', $this->evaluation->judul_pelatihan ?? '', '', '', ''];
        $data[] = ['Nama Penilai / Evaluator Name', '', '', ':', $this->evaluation->nama_penilai ?? '', '', '', ''];
        $data[] = ['Departemen Penilai / Evaluator Department', '', '', ':', $this->evaluation->departemen ?? '', '', '', ''];
        $data[] = ['Jabatan Penilai / Evaluator Position', '', '', ':', $this->evaluation->jabatan ?? '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];

        // Before Training Table
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['NO.', 'PERTANYAAN / QUESTIONS', 'NILAI / SCORE', '', '', '', '', ''];

        $beforeQuestions = $this->evaluation->before_training ?? [];
        $beforeValues = array_slice($beforeQuestions, 0, 5);

        // Before training header row
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['', '', 'SEBELUM PELATIHAN / BEFORE TRAINING', '', '', '', '', '', ''];

        if (count($beforeValues) > 0) {
            foreach ($beforeValues as $index => $q) {
                $question = $q['subject'] ?? '';
                $nilai = $q['nilai'] ?? 0;

                $data[] = [
                    $index + 1,
                    $question,
                    $nilai,
                    '',
                    '',
                    '',
                    '',
                    '',
                    ''
                ];
            }
        } else {
            for ($i = 1; $i <= 5; $i++) {
                $data[] = [$i, '', '', '', '', '', '', ''];
            }
        }

        // Calculate before average and conversion
        $beforeAvg = isset($beforeQuestions[5]) ? $beforeQuestions[5]['nilai'] : '0.00';
        $beforeConv = isset($beforeQuestions[6]) ? $beforeQuestions[6]['nilai'] : '-';

        $data[] = ['', '', 'Rata-rata / Average', $beforeAvg, '', '', '', '', ''];
        $data[] = ['', '', 'Konversi / Conversion', $beforeConv, '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];

        // After Training Table
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['', '', 'SETELAH PELATIHAN / AFTER TRAINING', '', '', '', '', '', ''];

        $afterQuestions = $this->evaluation->after_training ?? [];
        $afterValues = array_slice($afterQuestions, 0, 5);

        if (count($afterValues) > 0) {
            foreach ($afterValues as $index => $q) {
                $question = $q['subject'] ?? '';
                $nilai = $q['nilai'] ?? 0;

                $data[] = [
                    $index + 1,
                    $question,
                    $nilai,
                    '',
                    '',
                    '',
                    '',
                    '',
                    ''
                ];
            }
        } else {
            for ($i = 1; $i <= 5; $i++) {
                $data[] = [$i, '', '', '', '', '', '', ''];
            }
        }

        // Calculate after average and conversion
        $afterAvg = isset($afterQuestions[5]) ? $afterQuestions[5]['nilai'] : '0.00';
        $afterConv = isset($afterQuestions[6]) ? $afterQuestions[6]['nilai'] : '-';

        $data[] = ['', '', 'Rata-rata / Average', $afterAvg, '', '', '', '', ''];
        $data[] = ['', '', 'Konversi / Conversion', $afterConv, '', '', '', '', ''];

        // Conclusion
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = [
            'Kesimpulan / Conclusion :',
            '',
            '',
            'Apakah Trainee perlu Training Ulang / Does trainee need retraining : ',
            $this->evaluation->training_ulang ?? 'Tidak',
            '',
            '',
            '',
            ''
        ];

        // Notes
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['Catatan / Notes :', '', '', '', '', '', '', ''];
        $data[] = ['', $this->evaluation->komentar ?? '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];

        // Signature section
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['Dinilai oleh / Evaluated by,', 'Diketahui oleh / Known by,', 'Disetujui oleh / Approved by,', '', '', '', '', ''];
        $data[] = [$this->evaluation->nama_penilai ?? '', 'Irawan Firdiyanto', 'Yessy Anggraini', '', '', '', '', ''];
        $data[] = [
            '(Atasan Langsung / Direct Supervisor)',
            '(HRD Manager)',
            '(HRD)',
            '',
            '',
            '',
            '',
            '',
            ''
        ];

        return $data;
    }

    public function headings(): array
    {
        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 35,
            'C' => 5,
            'D' => 12,
            'E' => 12,
            'F' => 12,
            'G' => 12,
            'H' => 15,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 13],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            2 => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            3 => [
                'font' => ['bold' => true, 'size' => 11],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function title(): string
    {
        return 'Training Evaluation';
    }
}
