<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;

class DelimaNupValidationController extends Controller
{
    public function index(Request $request)
    {
        $activePeriod = Setting::where('is_active', true)->first();

        if (!$activePeriod) {
            return view('validasi-nup-delima.index', [
                'dataValidasi' => collect(),
                'activePeriod' => null,
                'status' => $request->status ?? 'all',
                'search' => $request->search,
            ]);
        }

        $status = $request->status ?? 'all';
        $search = $request->search;
        $sort = $request->sort ?? 'total_qty_cek';
        $direction = $request->direction ?? 'desc';

        $query = DB::table('checking_daily_reports')
            ->join('nup_records', 'checking_daily_reports.nup_record_id', '=', 'nup_records.id')
            ->whereBetween('checking_daily_reports.tgl_cek', [
                $activePeriod->tanggal_awal,
                $activePeriod->tanggal_akhir
            ])
            ->select(
                'nup_records.id',
                'nup_records.nup',
                'nup_records.part_no',
                'nup_records.ok_qty as qty_surat_jalan',
                DB::raw('COALESCE(SUM(checking_daily_reports.qty_cek_per_op), 0) as total_qty_cek')
            )
            ->groupBy(
                'nup_records.id',
                'nup_records.nup',
                'nup_records.part_no',
                'nup_records.ok_qty'
            );

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nup_records.nup', 'like', "%{$search}%")
                  ->orWhere('nup_records.part_no', 'like', "%{$search}%");
            });
        }

        $dataValidasi = $query->get()->map(function ($item) {

            $item->sisa_qty = $item->qty_surat_jalan - $item->total_qty_cek;

            if ($item->sisa_qty == 0) {
                $item->status = 'Selesai';
            } elseif ($item->sisa_qty > 0) {
                $item->status = 'Belum Selesai';
            } else {
                $item->status = 'Lebih Input';
            }

            return $item;
        });

        if ($sort == 'total_qty_cek') {
            $dataValidasi = $direction == 'asc'
                ? $dataValidasi->sortBy('total_qty_cek')
                : $dataValidasi->sortByDesc('total_qty_cek');
        }

        if ($sort == 'sisa_qty') {
            $dataValidasi = $direction == 'asc'
                ? $dataValidasi->sortBy('sisa_qty')
                : $dataValidasi->sortByDesc('sisa_qty');
        }

        if ($sort == 'status') {
            $dataValidasi = $direction == 'asc'
                ? $dataValidasi->sortBy('status')
                : $dataValidasi->sortByDesc('status');
        }

        if ($status !== 'all') {
            $dataValidasi = $dataValidasi->filter(function ($item) use ($status) {
                return $item->status === $status;
            });
        }

        return view('validasi-nup-delima.index', compact(
            'dataValidasi',
            'activePeriod',
            'status',
            'search'
        ));
    }
}