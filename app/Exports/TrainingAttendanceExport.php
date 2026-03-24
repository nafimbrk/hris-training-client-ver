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

class TrainingAttendanceExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $attendance;

    public function __construct($attendance)
    {
        $this->attendance = $attendance;
    }

    public function array(): array
    {
        $data = [];

        // FO number
        $data[] = ['FO-1415-5', '', '', '', '', ''];

        // Header
        $data[] = ['PT PIPA MAS PUTIH', '', '', '', '', ''];
        $data[] = ['DAFTAR PESERTA PELATIHAN', '', '', '', '', ''];
        $data[] = ['(TRAINING ATTENDANCE LIST)', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', ''];

        // Info section
        $data[] = ['Kelompok (Group)', '', ':', $this->attendance->kelompok ?? 'PT PIPA MAS PUTIH', '', ''];
        $data[] = ['Tempat (Venue)', '', ':', $this->attendance->tempat ?? '', '', ''];
        $data[] = ['Tanggal (Date)', '', ':', $this->attendance->tanggal ?? '', '', ''];
        $data[] = [
            'Waktu (Time)',
            '',
            ':',
            'Mulai (Start) : ' . ($this->attendance->waktu_dari ?? '') . ' WIB     Selesai (Finish) : ' . ($this->attendance->waktu_sampai ?? '') . ' WIB',
            '',
            ''
        ];
        $data[] = ['Topik (Subject)', '', ':', $this->attendance->topik ?? '', '', ''];
        $data[] = ['', '', '', '', ''];

        // Table header
        $data[] = ['NO.', 'NAMA (NAME)', 'DEPT.', 'JABATAN (POSITION)', 'TANDA TANGAN (SIGNATURE)'];

        // Attendees
        $attendees = is_array($this->attendance->participants) ? $this->attendance->participants : [];
        if (count($attendees) > 0) {
            foreach ($attendees as $index => $att) {
                $attData = (array) $att;
                $nama = $attData['nama_karyawan'] ?? $attData['nama_peserta'] ?? $attData['name'] ?? '';
                $dept = $attData['department'] ?? '';
                $jabatan = $attData['jabatan'] ?? $attData['position'] ?? '';

                $data[] = [
                    $index + 1,
                    $nama,
                    $dept,
                    $jabatan,
                    ''
                ];
            }
        } else {
            for ($i = 1; $i <= 20; $i++) {
                $data[] = [$i, '', '', '', ''];
            }
        }

        // Remarks section
        $data[] = ['', '', '', '', ''];
        $data[] = ['REMARKS / CATATAN:', '', '', '', ''];
        $data[] = [$this->attendance->remarks ?? '', '', '', '', ''];

        // Signature section
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['Sign by', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = [
            $this->attendance->instruktur ?? '',
            '',
            '',
            '',
            ''
        ];
        $data[] = [
            '(Instruktur / Instructor)',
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
            'B' => 30,
            'C' => 10,
            'D' => 25,
            'E' => 25,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            2 => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ],
            3 => [
                'font' => ['bold' => true, 'size' => 10],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ],
        ];
    }

    public function title(): string
    {
        return 'Training Attendance';
    }
}
