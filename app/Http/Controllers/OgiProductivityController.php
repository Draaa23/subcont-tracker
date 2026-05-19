<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OgiDailyReport;
use App\Models\OgiOperator;
use App\Models\Setting;
use App\Models\PartNoDelima;
use Carbon\Carbon;
use App\Models\PeriodHoliday;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OgiProductivityExport;

class OgiProductivityController extends Controller
{
    public function index(Request $request)
    {
        $periode = Setting::where('is_active', 1)->first();

        $query = OgiDailyReport::with(['operator', 'nupRecord'])
            ->whereBetween('tgl_ogi', [
                $periode->tanggal_awal,
                $periode->tanggal_akhir
            ]);

        if ($request->operator_id) {
            $query->where('operator_id', $request->operator_id);
        }

        if ($request->tanggal_awal) {
            $query->whereDate('tgl_ogi', '>=', Carbon::createFromFormat('d-m-Y', $request->tanggal_awal)->format('Y-m-d'));
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('tgl_ogi', '<=', Carbon::createFromFormat('d-m-Y', $request->tanggal_akhir)->format('Y-m-d'));
        }

        $reports = $query->orderBy('tgl_ogi', 'desc')->get();

        $operators = OgiOperator::orderBy('nama_operator')->get();

        $partNoStandards = PartNoDelima::pluck('std_waktu', 'part_no');

        $jumlahHariKerja = $this->hitungHariKerja(
            $periode->tanggal_awal,
            $periode->tanggal_akhir
        );

        $general = $reports->groupBy('operator_id')->map(function ($items) use ($jumlahHariKerja) {
            $operator = $items->first()->operator->nama_operator ?? '-';
            $totalNup = $items->count();

            $target = $jumlahHariKerja * 18;

            return [
                'operator' => $operator,
                'total_nup' => $totalNup,
                'target' => $target,
                'produktifitas' => $target > 0 ? ($totalNup / $target) * 100 : 0,
            ];
        })->sortByDesc('produktifitas');

        $harian = $reports->groupBy(function ($item) {
            return Carbon::parse($item->tgl_ogi)->format('Y-m-d') . '-' . $item->operator_id;
        })->map(function ($items) {
            $tanggal = Carbon::parse($items->first()->tgl_ogi)->format('Y-m-d');
            $operator = $items->first()->operator->nama_operator ?? '-';
            $totalNup = $items->count();
            $target = 18;

            return [
                'tanggal' => $tanggal,
                'operator' => $operator,
                'total_nup' => $totalNup,
                'target' => $target,
                'produktifitas' => ($totalNup / $target) * 100,
            ];
        })->sortByDesc('tanggal');

        $realProductivity = $reports->map(function ($report) use ($partNoStandards) {
            $partNo = $report->nupRecord->part_no ?? null;
            $stdWaktu = $partNo ? ($partNoStandards[$partNo] ?? 0) : 0;

            $qty = $report->qty_cek ?? 0;
            $jumlahOp = $report->jumlah_op > 0 ? $report->jumlah_op : 1;
            $lostTime = $report->waktu_jeda ?? 0;

            $jamMulai = Carbon::parse($report->jam_mulai);
            $jamSelesai = Carbon::parse($report->jam_selesai);

            $durasiMenit = $jamMulai->diffInMinutes($jamSelesai);
            $waktuAktual = max($durasiMenit - $lostTime, 0);

            $waktuStandar = $stdWaktu > 0
                ? (($qty * $stdWaktu) / 60) / $jumlahOp
                : 0;

            $produktifitasReal = $waktuAktual > 0
                ? ($waktuStandar / $waktuAktual) * 100
                : 0;

            $report->std_waktu = $stdWaktu;
            $report->waktu_standar_menit = round($waktuStandar, 1);
            $report->waktu_aktual_menit = round($waktuAktual, 1);
            $report->produktifitas_real = round($produktifitasReal, 1);

            return $report;
        });

        return view('ogi-productivity.index', compact(
            'periode',
            'reports',
            'operators',
            'general',
            'harian',
            'realProductivity'
        ));
    }

    public function export(Request $request)
    {
        $data = $this->getProductivityData($request);

        $type = $request->type ?? 'all';

        return Excel::download(
            new OgiProductivityExport($data, $type),
            'Produktivitas_OGI.xlsx'
        );
    }

    private function getProductivityData(Request $request)
    {
        $periode = Setting::where('is_active', 1)->first();

        $query = OgiDailyReport::with(['operator', 'nupRecord'])
            ->whereBetween('tgl_ogi', [
                $periode->tanggal_awal,
                $periode->tanggal_akhir
            ]);

        if ($request->operator_id) {
            $query->where('operator_id', $request->operator_id);
        }

        if ($request->tanggal_awal) {
            $query->whereDate('tgl_ogi', '>=', $request->tanggal_awal);
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('tgl_ogi', '<=', $request->tanggal_akhir);
        }

        $reports = $query->orderBy('tgl_ogi', 'desc')->get();

        $partNoStandards = \App\Models\PartNoDelima::pluck('std_waktu', 'part_no');

        $jumlahHariKerja = $this->hitungHariKerja(
            $periode->tanggal_awal,
            $periode->tanggal_akhir
        );

        $general = $reports->groupBy('operator_id')->map(function ($items) use ($jumlahHariKerja) {
            $operator = $items->first()->operator->nama_operator ?? '-';
            $totalNup = $items->count();
            $target = $jumlahHariKerja * 18;

            return [
                'operator' => $operator,
                'total_nup' => $totalNup,
                'target' => $target,
                'produktifitas' => $target > 0 ? ($totalNup / $target) * 100 : 0,
            ];
        })->sortByDesc('produktifitas');

        $harian = $reports->groupBy(function ($item) {
            return Carbon::parse($item->tgl_ogi)->format('Y-m-d') . '-' . $item->operator_id;
        })->map(function ($items) {
            $tanggal = Carbon::parse($items->first()->tgl_ogi)->format('Y-m-d');
            $operator = $items->first()->operator->nama_operator ?? '-';
            $totalNup = $items->count();
            $target = 18;

            return [
                'tanggal' => $tanggal,
                'operator' => $operator,
                'total_nup' => $totalNup,
                'target' => $target,
                'produktifitas' => ($totalNup / $target) * 100,
            ];
        })->sortByDesc('tanggal');

        $realProductivity = $reports->map(function ($report) use ($partNoStandards) {
            $partNo = $report->nupRecord->part_no ?? null;
            $stdWaktu = $partNo ? ($partNoStandards[$partNo] ?? 0) : 0;

            $qty = $report->qty_cek ?? 0;
            $jumlahOp = $report->jumlah_op > 0 ? $report->jumlah_op : 1;
            $lostTime = $report->waktu_jeda ?? 0;

            $jamMulai = Carbon::parse($report->jam_mulai);
            $jamSelesai = Carbon::parse($report->jam_selesai);

            $durasiMenit = $jamMulai->diffInMinutes($jamSelesai);
            $waktuAktual = max($durasiMenit - $lostTime, 0);

            $waktuStandar = $stdWaktu > 0
                ? (($qty * $stdWaktu) / 60) / $jumlahOp
                : 0;

            $produktifitasReal = $waktuAktual > 0
                ? ($waktuStandar / $waktuAktual) * 100
                : 0;

            $report->std_waktu = $stdWaktu;
            $report->waktu_standar_menit = round($waktuStandar, 1);
            $report->waktu_aktual_menit = round($waktuAktual, 1);
            $report->produktifitas_real = round($produktifitasReal, 1);

            return $report;
        });

        return [
            'general' => $general,
            'harian' => $harian,
            'realProductivity' => $realProductivity,
        ];
    }

    private function hitungHariKerja($tanggalAwal, $tanggalAkhir)
    {
        $start = Carbon::parse($tanggalAwal);
        $end = Carbon::parse($tanggalAkhir);

        $holidays = PeriodHoliday::whereBetween('tanggal_libur', [
            $start->format('Y-m-d'),
            $end->format('Y-m-d')
        ])->pluck('tanggal_libur')->map(function ($date) {
            return Carbon::parse($date)->format('Y-m-d');
        })->toArray();

        $hariKerja = 0;

        while ($start->lte($end)) {
            $tanggal = $start->format('Y-m-d');

            if (!$start->isSunday() && !in_array($tanggal, $holidays)) {
                $hariKerja++;
            }

            $start->addDay();
        }

        return $hariKerja;
    }
}