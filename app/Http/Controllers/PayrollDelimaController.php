<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CheckingDailyReport;
use App\Models\PartNoDelima;
use App\Models\Setting;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PayrollDelimaController extends Controller
{
    public function index(Request $request)
    {
        if (!session('payroll_delima_unlocked')) {
            return redirect()->route('dashboard')
                ->with('show_payroll_modal', true);
        }
        $activePeriod = Setting::where('is_active', true)->first();

        $query = CheckingDailyReport::with(['nupRecord', 'operator']);

        if ($activePeriod) {
            $query->whereBetween('tgl_cek', [
                $activePeriod->tanggal_awal,
                $activePeriod->tanggal_akhir
            ]);
        }

        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('nupRecord', function ($nup) use ($search) {
                    $nup->where('nup', 'like', "%{$search}%")
                        ->orWhere('part_no', 'like', "%{$search}%");
                })
                ->orWhereHas('operator', function ($op) use ($search) {
                    $op->where('nama_operator', 'like', "%{$search}%");
                });
            });
        }

        if ($request->tanggal_awal) {
            $query->whereDate('tgl_cek', '>=', $request->tanggal_awal);
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('tgl_cek', '<=', $request->tanggal_akhir);
        }

        $reports = $query->orderByDesc('tgl_cek')
            ->orderByDesc('id')
            ->get();

        $partPrices = PartNoDelima::all()->keyBy('part_no');

        $payrollDetails = $reports->map(function ($item) use ($partPrices) {
            $partNo = $item->nupRecord->part_no ?? null;
            $price = $partPrices[$partNo] ?? null;

            $hargaPabrik = $price->harga_pabrik ?? 0;
            $hargaDelima = $price->harga_delima ?? 0;
            $qty = $item->qty_cek_per_op ?? 0;

            return (object) [
                'id' => $item->id,
                'part_no' => $partNo ?? '-',
                'nup' => $item->nupRecord->nup ?? '-',
                'tgl_masuk' => $item->nupRecord->tgl_masuk ?? null,
                'tgl_cek' => $item->tgl_cek,
                'operator' => $item->operator->nama_operator ?? '-',
                'qty_cek_per_op' => $qty,
                'harga_pabrik' => $hargaPabrik,
                'harga_delima' => $hargaDelima,
                'gaji_pabrik' => $qty * $hargaPabrik,
                'gaji_op' => $qty * $hargaDelima,
            ];
        });

        $rekapOperator = $payrollDetails
            ->groupBy('operator')
            ->map(function ($rows, $operator) {
                return (object) [
                    'operator' => $operator,
                    'total_gaji_pabrik' => $rows->sum('gaji_pabrik'),
                    'total_gaji_op' => $rows->sum('gaji_op'),
                ];
            })
            ->sortByDesc('total_gaji_op')
            ->values();

        return view('payroll-delima.index', compact(
            'activePeriod',
            'payrollDetails',
            'rekapOperator'
        ));
    }
    public function exportDetail(Request $request)
{
    $activePeriod = Setting::where('is_active', true)->first();

    $query = CheckingDailyReport::with(['nupRecord', 'operator']);

    if ($activePeriod) {
        $query->whereBetween('tgl_cek', [
            $activePeriod->tanggal_awal,
            $activePeriod->tanggal_akhir
        ]);
    }

    $reports = $query->orderByDesc('tgl_cek')->orderByDesc('id')->get();
    $partPrices = PartNoDelima::all()->keyBy('part_no');

    return new StreamedResponse(function () use ($reports, $partPrices) {
        $handle = fopen('php://output', 'w');

        fputcsv($handle, [
            'ID', 'PART NO', 'NUP', 'TGL MASUK', 'TGL CEK', 'OPERATOR',
            'QTY CEK/OP', 'HARGA PABRIK', 'HARGA DELIMA', 'GAJI PABRIK', 'GAJI OP'
        ]);

        foreach ($reports as $item) {
            $partNo = $item->nupRecord->part_no ?? null;
            $price = $partPrices[$partNo] ?? null;

            $hargaPabrik = $price->harga_pabrik ?? 0;
            $hargaDelima = $price->harga_delima ?? 0;
            $qty = $item->qty_cek_per_op ?? 0;

            fputcsv($handle, [
                $item->id,
                $partNo ?? '-',
                $item->nupRecord->nup ?? '-',
                $item->nupRecord->tgl_masuk ?? '-',
                $item->tgl_cek,
                $item->operator->nama_operator ?? '-',
                $qty,
                $hargaPabrik,
                $hargaDelima,
                $qty * $hargaPabrik,
                $qty * $hargaDelima,
            ]);
        }

        fclose($handle);
    }, 200, [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="rincian-payroll-delima.csv"',
    ]);
}

    public function exportRekap(Request $request)
    {
        $activePeriod = Setting::where('is_active', true)->first();

        $query = CheckingDailyReport::with(['nupRecord', 'operator']);

        if ($activePeriod) {
            $query->whereBetween('tgl_cek', [
                $activePeriod->tanggal_awal,
                $activePeriod->tanggal_akhir
            ]);
        }

        $reports = $query->get();
        $partPrices = PartNoDelima::all()->keyBy('part_no');

        $rekap = $reports->map(function ($item) use ($partPrices) {
            $partNo = $item->nupRecord->part_no ?? null;
            $price = $partPrices[$partNo] ?? null;

            $qty = $item->qty_cek_per_op ?? 0;
            $hargaPabrik = $price->harga_pabrik ?? 0;
            $hargaDelima = $price->harga_delima ?? 0;

            return [
                'operator' => $item->operator->nama_operator ?? '-',
                'gaji_pabrik' => $qty * $hargaPabrik,
                'gaji_op' => $qty * $hargaDelima,
            ];
        })->groupBy('operator');

        return new StreamedResponse(function () use ($rekap) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'NO', 'OPERATOR', 'TOTAL GAJI PABRIK', 'TOTAL GAJI OP'
            ]);

            $no = 1;

            foreach ($rekap as $operator => $rows) {
                fputcsv($handle, [
                    $no++,
                    $operator,
                    $rows->sum('gaji_pabrik'),
                    $rows->sum('gaji_op'),
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="rekap-payroll-delima.csv"',
        ]);
    }
    public function unlock(Request $request)
    {
        $request->validate([
            'password' => 'required|digits:6',
        ]);

        if ($request->password !== '231122') {
            return back()->with('payroll_error', 'Password salah.');
        }

        session(['payroll_delima_unlocked' => true]);

        return redirect()->route('payroll-delima.index')
            ->with('payroll_success', 'Akses payroll berhasil dibuka.');
    }
}