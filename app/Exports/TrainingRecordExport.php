<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TrainingRecordExport implements WithMultipleSheets
{
    protected $record;
    protected $recordsPerPage = 20;

    public function __construct($record)
    {
        $this->record = $record;
    }

    public function sheets(): array
    {
        $sheets = [];

        $trainingDetails = is_array($this->record->training_details) ? $this->record->training_details : [];
        $totalRecords = count($trainingDetails);
        $totalPages = ceil($totalRecords / $this->recordsPerPage);
        if ($totalPages === 0) $totalPages = 1;

        for ($page = 1; $page <= $totalPages; $page++) {
            $sheets[] = new TrainingRecordSheet($this->record, $page, $this->recordsPerPage, $totalPages);
        }

        return $sheets;
    }
}

// Individual sheet for each page
class TrainingRecordSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle, ShouldAutoSize
{
    protected $record;
    protected $page;
    protected $recordsPerPage;
    protected $totalPages;

    public function __construct($record, $page, $recordsPerPage, $totalPages)
    {
        $this->record = $record;
        $this->page = $page;
        $this->recordsPerPage = $recordsPerPage;
        $this->totalPages = $totalPages;
    }

    public function collection()
    {
        $data = collect();

        // FO number
        $data->push(['FO-1416-2', '', '', '', '', '']);

        // Company name
        $data->push(['PT PIPA MAS PUTIH', '', '', '', '', '']);

        // Title
        $data->push(['TRAINING RECORDS', '', '', '', '', '']);
        $data->push(['', '', '', '', '', '']);

        // ✅ Employee info - dengan BRANCH digabung di baris POSITION
        $data->push(['NAME', ':', $this->record->nama_karyawan ?? '', 'PAGE NO.', ':', $this->page . ' / ' . $this->totalPages]);
        $data->push(['I.D. NO.', ':', $this->record->id_no ?? '', 'DEPARTMENT', ':', $this->record->department ?? '']);

        // ✅ Gabungkan POSITION dan BRANCH dalam satu baris
        $branch = $this->record->karyawan?->lok ?? '-';
        $data->push(['POSITION', ':', $this->record->position ?? '', 'LOCATION', ':', $branch]);

        $data->push(['', '', '', '', '', '']); // Empty separator row

        // Table header
        $data->push(['NO.', 'Training Program No.', 'DATE', 'JUDUL/TITLE', 'INSTRUCTURE', 'REMARKS (INTERNAL/EKSTERNAL)']);

        // Get training details for this page
        $trainingDetails = is_array($this->record->training_details) ? $this->record->training_details : [];
        $offset = ($this->page - 1) * $this->recordsPerPage;
        $pageRecords = array_slice($trainingDetails, $offset, $this->recordsPerPage);

        if (count($pageRecords) > 0) {
            foreach ($pageRecords as $index => $detail) {
                $description = $detail['description'] ?? '';

                $data->push([
                    $offset + $index + 1,
                    $detail['no_training'] ?? '',
                    isset($detail['tanggal']) ? date('d/m/Y', strtotime($detail['tanggal'])) : '',
                    $description,
                    $detail['instructure'] ?? '',
                    $detail['remarks'] ?? '',
                ]);
            }
        }

        // Fill remaining rows to make 20 rows per page
        $remainingRows = max(0, $this->recordsPerPage - count($pageRecords));
        for ($i = 0; $i < $remainingRows; $i++) {
            $data->push(['', '', '', '', '', '']);
        }

        // Signature section
        $data->push(['', '', '', '', '', '']);
        $data->push(['', '', '', '', '', '']);
        $data->push(['', '', '', '', '', 'Sign by']);
        $data->push(['', '', '', '', '', '']);
        $data->push(['', '', '', '', '', '']);
        $data->push(['', '', '', '', '', '']);
        $data->push(['', '', '', '', '', 'IRAWAN FIRDIYANTO']);
        $data->push(['', '', '', '', '', 'HRD Manager']);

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
            'B' => 18,
            'C' => 12,
            'D' => 30,
            'E' => 15,
            'F' => 20,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 10]],
            2 => ['font' => ['bold' => true, 'size' => 11]],
            3 => ['font' => ['bold' => true, 'size' => 11]],

            // ✅ Signature section - nomor baris disesuaikan (mundur 1 baris)
            '31' => [ // Sign by row
                'font' => ['size' => 10],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ],
            '32' => [ // Name row
                'font' => ['bold' => true, 'size' => 10],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ],
            '33' => [ // Title row
                'font' => ['size' => 9],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ],
        ];
    }

    public function title(): string
    {
        return 'Page ' . $this->page;
    }

    public function shouldAutoSize(): bool
    {
        return false;
    }
}
