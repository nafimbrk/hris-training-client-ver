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

class TrainingInstructionExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $instruction;

    public function __construct($instruction)
    {
        $this->instruction = $instruction;
    }

    public function array(): array
    {
        $data = [];

        // Header with FO number
        $data[] = ['FO-1415-5', '', '', '', '', ''];
        $data[] = ['PT PIPA MAS PUTIH', '', '', '', '', ''];
        $data[] = ['INSTRUKSI MENGIKUTI PELATIHAN', '', '', '', '', ''];
        $data[] = ['INSTRUCTION TO FOLLOW A TRAINING', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', ''];

        // Section 01 - Judul Pelatihan
        $data[] = ['01.', 'Judul Pelatihan', 'Title of Training', '', ''];
        $data[] = ['', '', '', ':', $this->instruction->judul_pelatihan ?? ''];
        $data[] = ['', '', '', '', ''];

        // Section 02 - Tujuan
        $data[] = ['02.', 'Tujuan', 'Purpose', '', ''];
        $data[] = ['', '', '', ':', $this->instruction->tujuan ?? ''];
        $data[] = ['', '', '', '', ''];

        // Section 03 - Tanggal
        $data[] = ['03.', 'Tanggal', 'Date', '', ''];
        $data[] = ['', '', '', ':', date('d/m/Y', strtotime($this->instruction->tanggal ?? '')) ?? ''];
        $data[] = ['', '', '', '', ''];

        // Section 04 - Waktu
        $data[] = ['04.', 'Waktu', 'Time', '', ''];
        $data[] = ['', '', '', ':', (date('H:i', strtotime($this->instruction->waktu_dari ?? ''))) . ' - ' . (date('H:i', strtotime($this->instruction->waktu_sampai ?? ''))) . ' WIB'];
        $data[] = ['', '', '', '', ''];

        // Section 05 - Instruktur
        $data[] = ['05.', 'Instruktur', 'Instructor', '', ''];
        $data[] = ['', '', '', ':', $this->instruction->instruktur ?? ''];
        $data[] = ['', '', '', '', ''];

        // Section 06 - Tempat
        $data[] = ['06.', 'Tempat', 'Venue', '', ''];
        $data[] = ['', '', '', ':', $this->instruction->tempat ?? ''];
        $data[] = ['', '', '', '', ''];

        // Section 07 - Daftar Peserta
        $data[] = ['07.', 'Daftar Peserta', 'List of Participants', '', ''];
        $data[] = ['', '', '', ':', ''];

        // Participant table header
        $data[] = ['NO.', 'NAMA (NAME)', 'DEPT.', 'JABATAN (POSITION)'];

        // Participants
        $participants = is_array($this->instruction->participants) ? $this->instruction->participants : [];
        if (count($participants) > 0) {
            foreach ($participants as $index => $participant) {
                $participant = (array) $participant;
                $nama = $participant['nama_karyawan'] ?? $participant['nama_peserta'] ?? $participant['name'] ?? '';
                $dept = $participant['department'] ?? '';
                $jabatan = $participant['jabatan'] ?? $participant['position'] ?? '';

                $data[] = [
                    $index + 1,
                    $nama,
                    $dept,
                    $jabatan,
                    ''
                ];
            }
        } else {
            for ($i = 1; $i <= 15; $i++) {
                $data[] = [$i, '', '', ''];
            }
        }

        // Equipment table header
        $data[] = ['', '', '', '', ''];
        $data[] = ['NO.', 'NAMA PERALATAN (NAME)'];

        // Equipment
        $equipment = is_array($this->instruction->equipment) ? $this->instruction->equipment : [];
        if (count($equipment) > 0) {
            foreach ($equipment as $index => $item) {
                $item = (array) $item;
                $name = $item->name ?? $item['name'] ?? $item ?? '';

                $data[] = [
                    $index + 1,
                    $name,
                    '',
                    '',
                    ''
                ];
            }
        } else {
            for ($i = 1; $i <= 10; $i++) {
                $data[] = [$i, '', '', '', ''];
            }
        }

        // Signature section
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['Disiapkan oleh', 'Disetujui oleh', '', '', ''];
        $data[] = ['(Prepared by)', '(Approved by)', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = ['', '', '', '', ''];
        $data[] = [
            '',
            '',
            '',
            '',
            ''
        ];
        $data[] = [
            'Yessy Anggraini',
            'Tohap Sirait',
            '',
            '',
            ''
        ];
        $data[] = [
            '(HRD Staff)',
            '(Plant Manager)',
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
            'B' => 25,
            'C' => 25,
            'D' => 30,
            'E' => 20,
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
        return 'Training Instruction';
    }
}
