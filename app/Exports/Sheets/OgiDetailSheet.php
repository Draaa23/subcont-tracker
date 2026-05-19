<?php

namespace App\Exports\Sheets;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class OgiDetailSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    protected $items;

    public function __construct($items)
    {
        $this->items = $items;
    }

    public function array(): array
    {
        $rows = [
            [
                'Tanggal',
                'Operator',
                'NUP',
                'Part No',
                'Checking Bagian',
                'QTY',
                'Jumlah OP',
                'Jam Mulai',
                'Jam Selesai',
                'Waktu Jeda',
                'STD Waktu',
                'Waktu Standar',
                'Waktu Aktual',
                'Produktivitas Real',
            ],
        ];

        foreach ($this->items as $item) {
            $rows[] = [
                Carbon::parse($item->tgl_ogi)->translatedFormat('d-M-Y'),
                $item->operator->nama_operator ?? '-',
                $item->nupRecord->nup ?? '-',
                $item->nupRecord->part_no ?? '-',
                $item->checking_bagian,
                $item->qty_cek,
                $item->jumlah_op,
                Carbon::parse($item->jam_mulai)->format('H:i'),
                Carbon::parse($item->jam_selesai)->format('H:i'),
                ($item->waktu_jeda ?? 0) . ' Menit',
                $item->std_waktu
                ? rtrim(rtrim(number_format($item->std_waktu, 2), '0'), '.') . ' detik'
                : '-',
                $item->waktu_standar_menit . ' Menit',
                $item->waktu_aktual_menit . ' Menit',
                number_format($item->produktifitas_real, 1) . '%',
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Detail Per NUP';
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
