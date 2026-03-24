<?php

namespace App\Exports;

use App\Models\TrainingProgram;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;

class TrainingProgramExport implements WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $data;
    protected $programs;
    protected $year;
    protected $date;
    protected $prepared_by;
    protected $approved_by;

    public function __construct($programs, $year = null, $date = null, $prepared_by = null, $approved_by = null)
    {
        $this->programs = $programs;
        $this->year = $year ?? ($programs->first() ? date('Y', strtotime($programs->first()->training_date)) : date('Y'));
        $this->date = $date ?? date('d F Y');
        $this->prepared_by = $prepared_by ?? 'DWIJ JAYANTI SETYOWATI';
        $this->approved_by = $approved_by ?? 'IRAWAN ERDIYANTO';
        $this->buildData();
    }

    public function buildData()
    {
        $data = [];
        $months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'];

        foreach ($this->programs as $index => $program) {
            // Collect training dates with status and position
            $trainings = [];
            if ($program->training_date) {
                $trainings[] = [
                    'date' => $program->training_date,
                    'month' => date('n', strtotime($program->training_date)),
                    'week' => min(ceil(date('j', strtotime($program->training_date)) / 7), 4),
                    'status' => $program->training_status ?? 'P',
                    'display' => date('d/m/Y', strtotime($program->training_date))
                ];
            }
            if ($program->training_date_2) {
                $trainings[] = [
                    'date' => $program->training_date_2,
                    'month' => date('n', strtotime($program->training_date_2)),
                    'week' => min(ceil(date('j', strtotime($program->training_date_2)) / 7), 4),
                    'status' => $program->training_status_2 ?? 'P',
                    'display' => ''
                ];
            }
            if ($program->training_date_3) {
                $trainings[] = [
                    'date' => $program->training_date_3,
                    'month' => date('n', strtotime($program->training_date_3)),
                    'week' => min(ceil(date('j', strtotime($program->training_date_3)) / 7), 4),
                    'status' => $program->training_status_3 ?? 'P',
                    'display' => ''
                ];
            }
            if ($program->training_date_4) {
                $trainings[] = [
                    'date' => $program->training_date_4,
                    'month' => date('n', strtotime($program->training_date_4)),
                    'week' => min(ceil(date('j', strtotime($program->training_date_4)) / 7), 4),
                    'status' => $program->training_status_4 ?? 'P',
                    'display' => ''
                ];
            }
            if ($program->training_date_5) {
                $trainings[] = [
                    'date' => $program->training_date_5,
                    'month' => date('n', strtotime($program->training_date_5)),
                    'week' => min(ceil(date('j', strtotime($program->training_date_5)) / 7), 4),
                    'status' => $program->training_status_5 ?? 'P',
                    'display' => ''
                ];
            }

            // ✅ FIX: Selalu gunakan $index untuk programIndex (konsisten)
            if (empty($trainings)) {
                $row = [];
                $row[] = $index + 1; // NO
                $row[] = $program->training_title; // TRAINING TITLE
                $row[] = $program->department; // DEPT
                $row[] = $program->type; // TYPE
                $row[] = $program->location; // LOC

                // Calendar cells (all empty)
                for ($m = 1; $m <= 12; $m++) {
                    for ($w = 1; $w <= 4; $w++) {
                        $row[] = ['value' => '', 'status' => null];
                    }
                }

                $row[] = ''; // TRAINING DATE
                $row[] = $program->evaluation_date ? date('d/m/Y', strtotime($program->evaluation_date)) : ''; // EVAL DATE
                $row[] = ''; // Second column for merged cell
                $row[] = $program->remarks ?? ''; // REMARKS
                $row[] = $index + 1; // TRG PRG NO

                // ✅ FIX: Gunakan $index, bukan $index + 1
                $data[] = [
                    'row' => $row,
                    'mergeInfo' => [
                        'isMain' => true,
                        'rowSpan' => 1,
                        'programIndex' => $index // ✅ FIX: konsisten
                    ]
                ];
            } else {
                // Create one row per training date
                foreach ($trainings as $i => $training) {
                    $row = [];

                    // Basic columns (only for first row)
                    if ($i === 0) {
                        $row[] = $index + 1; // NO
                        $row[] = $program->training_title; // TRAINING TITLE
                        $row[] = $program->department; // DEPT
                        $row[] = $program->type; // TYPE
                        $row[] = $program->location; // LOC
                    } else {
                        // Mark for merging with previous row
                        $row[] = null; // NO
                        $row[] = null; // TRAINING TITLE
                        $row[] = null; // DEPT
                        $row[] = null; // TYPE
                        $row[] = null; // LOC
                    }

                    // Calendar cells (12 months × 4 weeks = 48 cells)
                    foreach ($months as $mIndex => $month) {
                        $monthNum = $mIndex + 1;
                        for ($week = 1; $week <= 4; $week++) {
                            if ($training['month'] == $monthNum && $training['week'] == $week) {
                                $row[] = ['value' => $training['status'], 'status' => $training['status']];
                            } else {
                                $row[] = ['value' => '', 'status' => null];
                            }
                        }
                    }

                    // TRAINING DATE column (only this training's date)
                    $row[] = $training['display'];

                    // TRAINING EVALUATION DATE (only for first row)
                    if ($i === 0) {
                        $evalDate = $program->evaluation_date ? date('d/m/Y', strtotime($program->evaluation_date)) : '';
                        $row[] = $evalDate;
                        $row[] = ''; // Second column for merged cell
                    } else {
                        $row[] = null; // Will be merged
                        $row[] = null;
                    }

                    // REMARKS (only for first row)
                    if ($i === 0) {
                        $row[] = $program->remarks ?? '';
                    } else {
                        $row[] = null; // Will be merged
                    }

                    // TRG PRG NO (only for first row)
                    if ($i === 0) {
                        $row[] = $index + 1;
                    } else {
                        $row[] = null; // Will be merged
                    }

                    // ✅ FIX: Selalu gunakan $index untuk programIndex
                    $data[] = [
                        'row' => $row,
                        'mergeInfo' => [
                            'isMain' => $i === 0,
                            'rowSpan' => count($trainings),
                            'programIndex' => $index // ✅ FIX: konsisten
                        ]
                    ];
                }
            }
        }

        $this->data = $data;
    }

    public function headings(): array
    {
        // Return empty array - we'll build headers in registerEvents
        return [];
    }

    public function columnWidths(): array
    {
        $widths = [
            'A' => 4,  // NO
            'B' => 30, // TRAINING TITLE
            'C' => 10, // DEPT
            'D' => 12, // TYPE
            'E' => 8,  // LOC
        ];

        // 12 months × 4 weeks = 48 week columns
        $startCol = 'F';
        for ($i = 0; $i < 48; $i++) {
            $col = $this->getColumnLetter($i + 6); // Start from F (6th column)
            $widths[$col] = 3;
        }

        // After week columns
        $afterWeeksCol = $this->getColumnLetter(6 + 48); // After 48 week columns
        $widths[$afterWeeksCol] = 12; // TRAINING DATE
        $widths[$this->getColumnLetter(7 + 48)] = 10; // EVAL DATE 1
        $widths[$this->getColumnLetter(8 + 48)] = 3;  // EVAL DATE 2 (merged)
        $widths[$this->getColumnLetter(9 + 48)] = 10; // REMARKS
        $widths[$this->getColumnLetter(10 + 48)] = 6; // TRG PRG NO

        return $widths;
    }

    private function getColumnLetter($index)
    {
        $letter = '';
        while ($index > 0) {
            $index--;
            $letter = chr($index % 26 + 65) . $letter;
            $index = floor($index / 26);
        }
        return $letter;
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $tableStartRow = 7; // After header rows
                $highestRow = $tableStartRow + count($this->data) - 1; // Last data row

                // ===== HEADER SECTION (Rows 1-6) =====

                // Row 1: Company info
                $sheet->setCellValue('A1', 'FO-1412-4');
                $sheet->setCellValue('B1', 'PT PIPA MAS PUTIH');
                $sheet->mergeCells('B1:E1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle('A1:E1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                // Row 2: Empty
                $sheet->setCellValue('A2', '');

                // Row 3: Title - TRAINING PROGRAM (centered)
                $sheet->mergeCells('A3:E3');
                $sheet->setCellValue('A3', 'TRAINING PROGRAM');
                $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A3:E3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

                // Row 4: YEAR
                $sheet->mergeCells('A4:E4');
                $sheet->setCellValue('A4', 'YEAR : ' . $this->year);
                $sheet->getStyle('A4')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A4:E4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

                // Row 5: Empty
                $sheet->setCellValue('A5', '');

                // Row 6: DATE
                $sheet->mergeCells('A6:E6');
                $sheet->setCellValue('A6', ' DATE   : ' . $this->date);
                $sheet->getStyle('A6')->getFont()->setBold(true)->setSize(10);
                $sheet->getStyle('A6:E6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER);

                // ===== TABLE SECTION =====

                // Build table headers
                $months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'];

                // Row 7 - Main table headers
                $sheet->setCellValue('A7', 'NO.');
                $sheet->setCellValue('B7', 'TRAINING TITLE');
                $sheet->setCellValue('C7', 'DEPT.');
                $sheet->setCellValue('D7', 'TYPE INT/EKS');
                $sheet->setCellValue('E7', 'LOC.');

                // Month headers (row 7)
                $col = 6; // Start from F
                foreach ($months as $month) {
                    $sheet->setCellValueByColumnAndRow($col, 7, $month);
                    $sheet->setCellValueByColumnAndRow($col + 1, 7, '');
                    $sheet->setCellValueByColumnAndRow($col + 2, 7, '');
                    $sheet->setCellValueByColumnAndRow($col + 3, 7, '');
                    $col += 4;
                }

                $sheet->setCellValueByColumnAndRow($col, 7, 'TRAINING DATE');
                $sheet->setCellValueByColumnAndRow($col + 1, 7, 'TRAINING EVALUATION');
                $sheet->setCellValueByColumnAndRow($col + 3, 7, 'REMARKS');
                $sheet->setCellValueByColumnAndRow($col + 4, 7, "TRG.\nPRG\nNO");

                // Row 8 - Week numbers and empty for training evaluation
                $col = 6;
                for ($m = 0; $m < 12; $m++) {
                    $sheet->setCellValueByColumnAndRow($col, 8, '1');
                    $sheet->setCellValueByColumnAndRow($col + 1, 8, '2');
                    $sheet->setCellValueByColumnAndRow($col + 2, 8, '3');
                    $sheet->setCellValueByColumnAndRow($col + 3, 8, '4');
                    $col += 4;
                }

                // Row 9 - DATE for training evaluation
                $col = 6;
                for ($m = 0; $m < 12; $m++) {
                    $sheet->setCellValueByColumnAndRow($col, 9, '');
                    $sheet->setCellValueByColumnAndRow($col + 1, 9, '');
                    $sheet->setCellValueByColumnAndRow($col + 2, 9, '');
                    $sheet->setCellValueByColumnAndRow($col + 3, 9, '');
                    $col += 4;
                }
                $sheet->setCellValueByColumnAndRow($col + 1, 9, 'DATE');

                // Merge cells for table headers
                // Merge month headers (4 columns each)
                $col = 6;
                for ($m = 0; $m < 12; $m++) {
                    $sheet->mergeCellsByColumnAndRow($col, 7, $col + 3, 7);
                    $col += 4;
                }

                // TRAINING DATE - rowspan 3
                $sheet->mergeCellsByColumnAndRow($col, 7, $col, 9);

                // TRAINING EVALUATION - colspan 2, rowspan 2
                $sheet->mergeCellsByColumnAndRow($col + 1, 7, $col + 2, 8);

                // REMARKS - rowspan 3
                $sheet->mergeCellsByColumnAndRow($col + 3, 7, $col + 3, 9);

                // TRG PRG NO - rowspan 3
                $sheet->mergeCellsByColumnAndRow($col + 4, 7, $col + 4, 9);

                // Write data starting from row 10
                $rowNum = 10;
                $programStartRow = 10;
                $currentProgramIndex = null;
                $programRowCount = 0;

                foreach ($this->data as $dataItem) {
                    $row = $dataItem['row'];
                    $mergeInfo = $dataItem['mergeInfo'];

                    // Track program for merging
                    if ($currentProgramIndex !== $mergeInfo['programIndex']) {
                        // New program
                        $currentProgramIndex = $mergeInfo['programIndex'];
                        $programStartRow = $rowNum;
                        $programRowCount = 1;
                    } else {
                        $programRowCount++;
                    }

                    $col = 1;
                    foreach ($row as $value) {
                        if (is_array($value) && isset($value['value'])) {
                            // Calendar cell with status data
                            $sheet->setCellValueByColumnAndRow($col, $rowNum, $value['value']);
                        } elseif ($value === null) {
                            // Skip - will be merged
                            $sheet->setCellValueByColumnAndRow($col, $rowNum, '');
                        } else {
                            // Regular cell
                            $sheet->setCellValueByColumnAndRow($col, $rowNum, $value);
                        }
                        $col++;
                    }
                    $rowNum++;
                }

                // Apply merges for basic columns (NO, TITLE, DEPT, TYPE, LOC)
                $rowNum = 10;
                $currentProgramIndex = null;
                $programStartRow = 10;
                $programRowSpan = 1;

                foreach ($this->data as $dataItem) {
                    $mergeInfo = $dataItem['mergeInfo'];

                    if ($currentProgramIndex !== $mergeInfo['programIndex']) {
                        // New program - merge previous program if it had multiple rows
                        if ($currentProgramIndex !== null && $programRowSpan > 1) {
                            $endRow = $rowNum - 1;

                            // Merge columns A-E (NO, TITLE, DEPT, TYPE, LOC)
                            for ($col = 1; $col <= 5; $col++) {
                                $sheet->mergeCellsByColumnAndRow($col, $programStartRow, $col, $endRow);
                            }

                            // Merge EVAL DATE columns
                            $evalCol1 = 6 + 48 + 1;
                            $evalCol2 = 6 + 48 + 2;
                            $sheet->mergeCellsByColumnAndRow($evalCol1, $programStartRow, $evalCol1, $endRow);
                            $sheet->mergeCellsByColumnAndRow($evalCol2, $programStartRow, $evalCol2, $endRow);

                            // Merge REMARKS column
                            $remarksCol = 6 + 48 + 3;
                            $sheet->mergeCellsByColumnAndRow($remarksCol, $programStartRow, $remarksCol, $endRow);

                            // Merge TRG PRG NO column
                            $prgNoCol = 6 + 48 + 4;
                            $sheet->mergeCellsByColumnAndRow($prgNoCol, $programStartRow, $prgNoCol, $endRow);
                        }

                        // Reset for new program
                        $currentProgramIndex = $mergeInfo['programIndex'];
                        $programStartRow = $rowNum;
                        $programRowSpan = $mergeInfo['rowSpan'];
                    }

                    $rowNum++;
                }

                // Merge last program if it had multiple rows
                if ($currentProgramIndex !== null && $programRowSpan > 1) {
                    $endRow = $rowNum - 1;

                    // Merge columns A-E
                    for ($col = 1; $col <= 5; $col++) {
                        $sheet->mergeCellsByColumnAndRow($col, $programStartRow, $col, $endRow);
                    }

                    // Merge EVAL DATE columns
                    $evalCol1 = 6 + 48 + 1;
                    $evalCol2 = 6 + 48 + 2;
                    $sheet->mergeCellsByColumnAndRow($evalCol1, $programStartRow, $evalCol1, $endRow);
                    $sheet->mergeCellsByColumnAndRow($evalCol2, $programStartRow, $evalCol2, $endRow);

                    // Merge REMARKS column
                    $remarksCol = 6 + 48 + 3;
                    $sheet->mergeCellsByColumnAndRow($remarksCol, $programStartRow, $remarksCol, $endRow);

                    // Merge TRG PRG NO column
                    $prgNoCol = 6 + 48 + 4;
                    $sheet->mergeCellsByColumnAndRow($prgNoCol, $programStartRow, $prgNoCol, $endRow);
                }

                // Style table
                $lastCol = $this->getColumnLetter(6 + 48 + 4); // After all columns
                $tableEndRow = $tableStartRow + count($this->data) + 2; // Including header rows

                $sheet->getStyle('A7:' . $lastCol . $tableEndRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('000000');

                // Style table headers
                $sheet->getStyle('A7:' . $lastCol . '9')
                    ->getFont()
                    ->setBold(true)
                    ->setSize(8);

                $sheet->getStyle('A7:' . $lastCol . '9')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);

                // Style data cells
                $sheet->getStyle('A10:' . $lastCol . $tableEndRow)
                    ->getFont()
                    ->setSize(7);

                $sheet->getStyle('A10:' . $lastCol . $tableEndRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);

                // Left align training title and training date columns
                $sheet->getStyle('B10:B' . $tableEndRow)
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $trainingDateCol = $this->getColumnLetter(6 + 48);
                $sheet->getStyle($trainingDateCol . '10:' . $trainingDateCol . $tableEndRow)
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Apply status colors to week cells (background + font color)
                $startWeekCol = 6; // F
                $endWeekCol = $startWeekCol + 48 - 1; // 48 week columns

                $rowNum = 10;
                foreach ($this->data as $dataItem) {
                    $row = $dataItem['row'];

                    for ($col = $startWeekCol; $col <= $endWeekCol; $col++) {
                        $cellData = $row[$col - 1];

                        if (is_array($cellData) && isset($cellData['status']) && $cellData['status']) {
                            $status = $cellData['status'];

                            // Determine color based on status
                            $bgColor = null;
                            $fontColor = 'FFFFFF'; // Default white text

                            if ($status == 'A') {
                                $bgColor = '00AA00'; // Green
                                $fontColor = 'FFFFFF'; // White text
                            } elseif ($status == 'R') {
                                $bgColor = 'FFCC00'; // Yellow
                                $fontColor = '000000'; // Black text
                            } elseif ($status == 'P') {
                                $bgColor = 'FF0000'; // Red
                                $fontColor = 'FFFFFF'; // White text
                            }

                            if ($bgColor) {
                                // Apply background color
                                $sheet->getStyleByColumnAndRow($col, $rowNum)
                                    ->getFill()
                                    ->setFillType(Fill::FILL_SOLID)
                                    ->getStartColor()
                                    ->setRGB($bgColor);

                                // Apply font color
                                $sheet->getStyleByColumnAndRow($col, $rowNum)
                                    ->getFont()
                                    ->getColor()
                                    ->setRGB($fontColor);

                                // Make text bold
                                $sheet->getStyleByColumnAndRow($col, $rowNum)
                                    ->getFont()
                                    ->setBold(true);
                            }
                        }
                    }
                    $rowNum++;
                }

                // ===== LEGEND SECTION =====
                $legendRow = $tableEndRow + 2;
                $sheet->setCellValue('A' . $legendRow, 'LEGEND:');
                $sheet->getStyle('A' . $legendRow)->getFont()->setBold(true)->setSize(10);

                // PLAN - Red background
                $sheet->setCellValue('B' . $legendRow, 'P');
                $sheet->getStyle('B' . $legendRow)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FF0000');
                $sheet->getStyle('B' . $legendRow)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'))->setBold(true);
                $sheet->getStyle('B' . $legendRow)->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('000000');
                $sheet->getStyle('B' . $legendRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->setCellValue('C' . $legendRow, 'PLAN');
                $sheet->getStyle('C' . $legendRow)->getFont()->setSize(10);

                // RESCHEDULE - Yellow background
                $sheet->setCellValue('E' . $legendRow, 'R');
                $sheet->getStyle('E' . $legendRow)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFCC00');
                $sheet->getStyle('E' . $legendRow)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('000000'))->setBold(true);
                $sheet->getStyle('E' . $legendRow)->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('000000');
                $sheet->getStyle('E' . $legendRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->setCellValue('F' . $legendRow, 'RESCHEDULE');
                $sheet->getStyle('F' . $legendRow)->getFont()->setSize(10);

                // ACTUAL - Green background
                $sheet->setCellValue('H' . $legendRow, 'A');
                $sheet->getStyle('H' . $legendRow)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('00AA00');
                $sheet->getStyle('H' . $legendRow)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'))->setBold(true);
                $sheet->getStyle('H' . $legendRow)->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('000000');
                $sheet->getStyle('H' . $legendRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->setCellValue('I' . $legendRow, 'ACTUAL');
                $sheet->getStyle('I' . $legendRow)->getFont()->setSize(10);

                // ===== SIGNATURE SECTION =====
                $signatureRow = $legendRow + 2;

                // Prepared by
                $sheet->mergeCells('A' . $signatureRow . ':E' . $signatureRow);
                $sheet->setCellValue('A' . $signatureRow, 'Prepared by,');
                $sheet->getStyle('A' . $signatureRow)->getFont()->setSize(10);
                $sheet->getStyle('A' . $signatureRow . ':E' . $signatureRow)
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A' . ($signatureRow + 1) . ':E' . ($signatureRow + 1));
                $sheet->setCellValue('A' . ($signatureRow + 1), ''); // Empty space for signature
                $sheet->getRowDimension($signatureRow + 1)->setRowHeight(50);

                $sheet->mergeCells('A' . ($signatureRow + 2) . ':E' . ($signatureRow + 2));
                $sheet->setCellValue('A' . ($signatureRow + 2), $this->prepared_by);
                $sheet->getStyle('A' . ($signatureRow + 2))->getFont()->setBold(true)->setSize(10);
                $sheet->getStyle('A' . ($signatureRow + 2) . ':E' . ($signatureRow + 2))
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . ($signatureRow + 2))->getBorders()
                    ->getBottom()->setBorderStyle(Border::BORDER_THIN);

                $sheet->mergeCells('A' . ($signatureRow + 3) . ':E' . ($signatureRow + 3));
                $sheet->setCellValue('A' . ($signatureRow + 3), '( HRD Supervisor )');
                $sheet->getStyle('A' . ($signatureRow + 3))->getFont()->setSize(9);
                $sheet->getStyle('A' . ($signatureRow + 3) . ':E' . ($signatureRow + 3))
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Approved by
                $approvedCol = $this->getColumnLetter(6 + 48 + 3); // Last column
                $approvedStartCol = $this->getColumnLetter(6 + 48 - 5); // 5 columns before last
                $sheet->mergeCells($approvedStartCol . $signatureRow . ':' . $approvedCol . $signatureRow);
                $sheet->setCellValue($approvedStartCol . $signatureRow, 'Approved by,');
                $sheet->getStyle($approvedStartCol . $signatureRow)->getFont()->setSize(10);
                $sheet->getStyle($approvedStartCol . $signatureRow . ':' . $approvedCol . $signatureRow)
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells($approvedStartCol . ($signatureRow + 1) . ':' . $approvedCol . ($signatureRow + 1));
                $sheet->setCellValue($approvedStartCol . ($signatureRow + 1), ''); // Empty space for signature
                $sheet->getRowDimension($signatureRow + 1)->setRowHeight(50);

                $sheet->mergeCells($approvedStartCol . ($signatureRow + 2) . ':' . $approvedCol . ($signatureRow + 2));
                $sheet->setCellValue($approvedStartCol . ($signatureRow + 2), $this->approved_by);
                $sheet->getStyle($approvedStartCol . ($signatureRow + 2))->getFont()->setBold(true)->setSize(10);
                $sheet->getStyle($approvedStartCol . ($signatureRow + 2) . ':' . $approvedCol . ($signatureRow + 2))
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($approvedStartCol . ($signatureRow + 2))->getBorders()
                    ->getBottom()->setBorderStyle(Border::BORDER_THIN);

                $sheet->mergeCells($approvedStartCol . ($signatureRow + 3) . ':' . $approvedCol . ($signatureRow + 3));
                $sheet->setCellValue($approvedStartCol . ($signatureRow + 3), '( HRD Manager )');
                $sheet->getStyle($approvedStartCol . ($signatureRow + 3))->getFont()->setSize(9);
                $sheet->getStyle($approvedStartCol . ($signatureRow + 3) . ':' . $approvedCol . ($signatureRow + 3))
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Set row heights for table
                for ($row = 10; $row <= $tableEndRow; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(25);
                }

                // Set page setup to landscape
                $sheet->getPageSetup()
                    ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
                    ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);

                // Set smaller margins
                $sheet->getPageMargins()
                    ->setTop(0.2)
                    ->setRight(0.2)
                    ->setBottom(0.2)
                    ->setLeft(0.2);

                // Set fit to page
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
            },
        ];
    }

    public function title(): string
    {
        return 'Training Program';
    }
}
