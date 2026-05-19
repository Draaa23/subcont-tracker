<?php

namespace App\Exports\Sheets;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\WithStyles;

class OgiDailySheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    protected $harian;

    public function __construct($harian)
    {
        $this->harian = $harian;
    }

    public function array(): array
    {
        $rows = [
            ['Tanggal', 'Operator', 'Aktual NUP', 'Target Harian', 'Produktivitas Harian'],
        ];

        foreach ($this->harian as $item) {
            $rows[] = [
                Carbon::parse($item['tanggal'])->translatedFormat('d-M-Y'),
                $item['operator'],
                $item['total_nup'],
                $item['target'],
                number_format($item['produktifitas'], 1) . '%',
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Harian';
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