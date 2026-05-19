<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CheckingDailyReport;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DatabaseDelimaController extends Controller
{
    public function index(Request $request)
    {
        $dataDelima = CheckingDailyReport::with(['nupRecord', 'operator'])
            ->when($request->search, function ($query) use ($request) {
                $search = $request->search;

                $query->whereHas('nupRecord', function ($q) use ($search) {
                    $q->where('nup', 'like', "%{$search}%")
                      ->orWhere('part_no', 'like', "%{$search}%");
                })
                ->orWhereHas('operator', function ($q) use ($search) {
                    $q->where('nama_operator', 'like', "%{$search}%");
                });
            })
            ->when($request->tanggal_awal, function ($query) use ($request) {
                $query->whereDate('tgl_cek', '>=', $request->tanggal_awal);
            })
            ->when($request->tanggal_akhir, function ($query) use ($request) {
                $query->whereDate('tgl_cek', '<=', $request->tanggal_akhir);
            })
            ->orderByDesc('tgl_cek')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('database-delima.index', compact('dataDelima'));
    }

    public function export(Request $request)
    {
        $dataDelima = CheckingDailyReport::with(['nupRecord', 'operator'])
            ->when($request->search, function ($query) use ($request) {
                $search = $request->search;

                $query->whereHas('nupRecord', function ($q) use ($search) {
                    $q->where('nup', 'like', "%{$search}%")
                      ->orWhere('part_no', 'like', "%{$search}%");
                })
                ->orWhereHas('operator', function ($q) use ($search) {
                    $q->where('nama_operator', 'like', "%{$search}%");
                });
            })
            ->when($request->tanggal_awal, function ($query) use ($request) {
                $query->whereDate('tgl_cek', '>=', $request->tanggal_awal);
            })
            ->when($request->tanggal_akhir, function ($query) use ($request) {
                $query->whereDate('tgl_cek', '<=', $request->tanggal_akhir);
            })
            ->orderByDesc('tgl_cek')
            ->orderByDesc('id')
            ->get();

        $response = new StreamedResponse(function () use ($dataDelima) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'NUP',
                'PART NO',
                'TGL CEK',
                'NAMA OP',
                'QTY CEK',
                'JUMLAH OP',
                'QTY CEK/OP',
            ]);

            foreach ($dataDelima as $item) {
                fputcsv($handle, [
                    $item->id,
                    $item->nupRecord->nup ?? '-',
                    $item->nupRecord->part_no ?? '-',
                    $item->tgl_cek,
                    $item->operator->nama_operator ?? '-',
                    $item->qty_cek,
                    $item->jumlah_op,
                    $item->qty_cek_per_op,
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="database-delima.csv"');

        return $response;
    }
}