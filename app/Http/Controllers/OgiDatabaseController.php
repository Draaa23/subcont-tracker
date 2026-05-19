<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OgiDailyReport;
use App\Exports\OgiDatabaseExport;
use Maatwebsite\Excel\Facades\Excel;

class OgiDatabaseController extends Controller
{
    public function index(Request $request)
    {
        $query = OgiDailyReport::with(['nupRecord', 'operator']);

        if ($request->filled('search')) {
            $search = $request->search;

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

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tgl_ogi', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tgl_ogi', '<=', $request->tanggal_akhir);
        }

        $dataOgi = $query->orderByDesc('tgl_ogi')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('database-ogi.index', compact('dataOgi'));
    }
    public function export(Request $request)
    {
        return Excel::download(
            new OgiDatabaseExport($request->all()),
            'database-ogi.xlsx'
        );
    }
}