<?php

namespace App\Http\Controllers;

use App\Models\InlineMawarRecord;
use Illuminate\Http\Request;
use App\Models\NupRecord;

class InlineMawarRecordController extends Controller
{
    public function index()
    {
        $records = NupRecord::where('subcont_id', session('subcont_id'))
            ->where('sumber', 'inline_mawar')
            ->latest()
            ->get();

        return view('inline-mawar-records.index', [
            'inlineRecords' => $records
        ]);
    }

    public function store(Request $request)
    {
        NupRecord::create([
            'subcont_id' => session('subcont_id'),
            'sumber' => 'inline_mawar',
            'nup' => $request->nup,
            'part_no' => $request->part_no,
            'ok_qty' => $request->qty,
            'tgl_masuk' => $request->tgl_surat_jalan,
        ]);

        return redirect()->route('inline-mawar-records.index')
            ->with('success', 'Data surat jalan inline Mawar berhasil ditambahkan.');
    }

    public function update(Request $request, InlineMawarRecord $inlineMawarRecord)
    {
        $inlineMawarRecord->update([
            'nup' => $request->nup,
            'part_no' => $request->part_no,
            'qty' => $request->qty,
            'tgl_surat_jalan' => $request->tgl_surat_jalan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('inline-mawar-records.index')
            ->with('success', 'Data surat jalan inline Mawar berhasil diperbarui.');
    }

    public function destroy(InlineMawarRecord $inlineMawarRecord)
    {
        $inlineMawarRecord->delete();

        return redirect()->route('inline-mawar-records.index')
            ->with('success', 'Data surat jalan inline Mawar berhasil dihapus.');
    }
}