<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NupRecord;
use App\Imports\NupRecordsImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Subcont;

class NupRecordController extends Controller
{
    public function index()
    {
        $activeSubcontId = session('subcont_id');

        $nupRecords = NupRecord::where('subcont_id', $activeSubcontId)
            ->latest()
            ->paginate(50);

        return view('nup-records.index', compact('nupRecords'));
    }

    public function store(Request $request)
    {
        $activeSubcontId = session('subcont_id');

        if (!$activeSubcontId) {
            return redirect()->route('nup-records.index')
                ->with('error', 'Subcont aktif tidak ditemukan.');
        }

        NupRecord::create([
            'subcont_id' => $activeSubcontId,
            'sumber' => 'pabrik',
            'nup' => $request->nup,
            'part_no' => $request->part_no,
            'ok_qty' => $request->ok_qty,
            'tgl_masuk' => $request->tgl_masuk,
        ]);

        return redirect()->route('nup-records.index')
            ->with('success', 'Data NUP berhasil ditambahkan.');
    }

    public function edit(NupRecord $nupRecord)
    {
        return view('nup-records.edit', compact('nupRecord'));
    }

    public function update(Request $request, NupRecord $nupRecord)
    {
        $nupRecord->update([
            'subcont_id' => session('subcont_id'),
            'nup' => $request->nup,
            'part_no' => $request->part_no,
            'ok_qty' => $request->ok_qty,
            'tgl_masuk' => $request->tgl_masuk,
        ]);

        return redirect()->route('nup-records.index')
            ->with('success', 'Data NUP berhasil diperbarui.');
    }

    public function destroy(NupRecord $nupRecord)
    {
        $nupRecord->delete();

        return redirect()->route('nup-records.index')
            ->with('success', 'Data NUP berhasil dihapus.');
    }

    public function import(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls',
        ]);

        Excel::import(
            new NupRecordsImport,
            $request->file('file')
        );

        return redirect()
            ->route('nup-records.index')
            ->with('success', 'Data surat jalan berhasil diimport.');
    }

    public function searchNup(Request $request)
    {
        $keyword = $request->q;

        $data = NupRecord::where('nup', 'LIKE', "%{$keyword}%")
            ->limit(10)
            ->get(['id', 'nup', 'part_no', 'ok_qty']);

        return response()->json($data);
    }
}