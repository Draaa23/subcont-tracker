<?php

namespace App\Exports;

use App\Models\OgiDailyReport;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OgiDatabaseExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = OgiDailyReport::with(['nupRecord', 'operator']);

        if (!empty($this->request['search'])) {
            $search = $this->request['search'];

            $query->where(function ($q) use ($search) {
                $q->whereHas('nupRecord', function ($nup) use ($search) {
                    $nup->where('nup', 'like', "%{$search}%")
                        ->orWhere('part_no', 'like', "%{$search}%");
                })
                ->orWhereHas('operator', function ($op) use ($search) {
                    $op->where('nama_operator', 'like', "%{$search}%");
                })
                ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if (!empty($this->request['tanggal_awal'])) {
            $query->whereDate('tgl_ogi', '>=', $this->request['tanggal_awal']);
        }

        if (!empty($this->request['tanggal_akhir'])) {
            $query->whereDate('tgl_ogi', '<=', $this->request['tanggal_akhir']);
        }

        return $query->orderByDesc('tgl_ogi')
            ->orderByDesc('id')
            ->get()
            ->map(function ($item) {
                return [
                    $item->id,
                    $item->nupRecord->nup ?? '-',
                    $item->nupRecord->part_no ?? '-',
                    $item->operator->nama_operator ?? '-',
                    Carbon::parse($item->tgl_ogi)->translatedFormat('d-M-Y'),
                    $item->qty_cek,
                    $item->jumlah_op,
                    $item->qty_ogi_per_op,
                    Carbon::parse($item->jam_mulai)->format('H:i'),
                    Carbon::parse($item->jam_selesai)->format('H:i'),
                    rtrim(rtrim(number_format($item->waktu_ogi, 2, '.', ''), '0'), '.') . ' Jam',
                    $item->waktu_jeda,
                    $item->keterangan,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'NUP',
            'PART NO',
            'OPERATOR',
            'TGL OGI',
            'QTY CEK',
            'JUMLAH OP',
            'QTY OGI/OP',
            'JAM MULAI',
            'JAM SELESAI',
            'WAKTU OGI',
            'WAKTU JEDA',
            'KETERANGAN',
        ];
    }
}