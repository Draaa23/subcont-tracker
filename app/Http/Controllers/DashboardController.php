<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OgiDailyReport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $activePeriod = Setting::where('is_active', true)->first();

        $query = OgiDailyReport::query();

        if ($activePeriod) {
            $query->whereBetween('tgl_ogi', [
                $activePeriod->tanggal_awal,
                $activePeriod->tanggal_akhir
            ]);

            $target = 18 * $this->hitungHariKerja(
                $activePeriod->tanggal_awal,
                $activePeriod->tanggal_akhir
            );
        } else {
            $target = 0;
        }

        $operatorStats = $query
            ->select(
                'operator_id',
                DB::raw('COUNT(*) as total_nup')
            )
            ->with('operator')
            ->groupBy('operator_id')
            ->orderByDesc('total_nup')
            ->get();

        $totalNup = $operatorStats->sum('total_nup');

        $topOperator = $operatorStats->first();

        $underTarget = $operatorStats
            ->filter(fn($item) => $item->total_nup < $target)
            ->count();

        return view('dashboard', compact(
            'activePeriod',
            'target',
            'totalNup',
            'topOperator',
            'underTarget',
            'operatorStats'
        ));
    }

    private function hitungHariKerja($tanggalAwal, $tanggalAkhir)
    {
        $start = Carbon::parse($tanggalAwal);
        $end = Carbon::parse($tanggalAkhir);

        $hariKerja = 0;

        while ($start->lte($end)) {
            if (!$start->isSunday()) {
                $hariKerja++;
            }

            $start->addDay();
        }

        return $hariKerja;
    }
}