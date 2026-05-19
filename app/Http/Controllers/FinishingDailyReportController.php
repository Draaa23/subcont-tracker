<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FinishingDailyReport;
use App\Models\Subcont;

class FinishingDailyReportController extends Controller
{
    private function mawarSubcont()
    {
        return Subcont::whereRaw('LOWER(TRIM(nama_subcont)) = ?', ['mawar'])->first();
    }

    public function index()
    {
        $subcont = $this->mawarSubcont();

        $reports = $subcont
            ? FinishingDailyReport::where('subcont_id', $subcont->id)->latest()->paginate(50)
            : collect();

        return view('finishing-daily-reports.index', compact('reports'));
    }

    public function store(Request $request)
    {
        $subcont = $this->mawarSubcont();

        if (!$subcont) {
            return redirect()->back()->with('error', 'Subcont Mawar tidak ditemukan.');
        }

        FinishingDailyReport::create([
            'subcont_id' => $subcont->id,
            'nup' => $request->nup,
            'part_no' => $request->part_no,
            'qty' => $request->qty,
            'tgl_cek' => $request->tgl_cek,
            'nama_op' => strtoupper($request->nama_op),
            'qty_cek' => $request->qty_cek,
            'jumlah_op' => $request->jumlah_op,
            'qty_cek_op' => $request->qty_cek_op,
        ]);

        return redirect()->route('finishing-daily-reports.index')
            ->with('success', 'Data finishing berhasil ditambahkan.');
    }

    public function update(Request $request, FinishingDailyReport $finishingDailyReport)
    {
        $finishingDailyReport->update([
            'nup' => $request->nup,
            'part_no' => $request->part_no,
            'qty' => $request->qty,
            'tgl_cek' => $request->tgl_cek,
            'nama_op' => strtoupper($request->nama_op),
            'qty_cek' => $request->qty_cek,
            'jumlah_op' => $request->jumlah_op,
            'qty_cek_op' => $request->qty_cek_op,
        ]);

        return redirect()->route('finishing-daily-reports.index')
            ->with('success', 'Data finishing berhasil diperbarui.');
    }

    public function destroy(FinishingDailyReport $finishingDailyReport)
    {
        $finishingDailyReport->delete();

        return redirect()->route('finishing-daily-reports.index')
            ->with('success', 'Data finishing berhasil dihapus.');
    }
}