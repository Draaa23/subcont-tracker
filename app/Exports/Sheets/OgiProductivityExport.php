<?php

namespace App\Exports;

use App\Exports\Sheets\OgiGeneralSheet;
use App\Exports\Sheets\OgiDailySheet;
use App\Exports\Sheets\OgiDetailSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class OgiProductivityExport implements WithMultipleSheets
{
    protected $data;
    protected $type;

    public function __construct($data, $type = 'all')
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function sheets(): array
    {
        $sheets = [];

        if ($this->type === 'all' || $this->type === 'general') {
            $sheets[] = new OgiGeneralSheet($this->data['general']);
        }

        if ($this->type === 'all' || $this->type === 'harian') {
            $sheets[] = new OgiDailySheet($this->data['harian']);
        }

        if ($this->type === 'all' || $this->type === 'detail') {
            $sheets[] = new OgiDetailSheet($this->data['realProductivity']);
        }

        return $sheets;
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        // Header
        $sheet->getStyle('A1:' . $highestColumn . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '1F2937'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Border semua cell
        $sheet->getStyle('A1:' . $highestColumn . $highestRow)
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Wrap text
        $sheet->getStyle('A1:' . $highestColumn . $highestRow)
            ->getAlignment()
            ->setWrapText(true);

        // Freeze header
        $sheet->freezePane('A2');

        return [];
    }
}