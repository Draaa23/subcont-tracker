<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PartNoMawar;
use App\Imports\PartNoMawarsImport;
use Maatwebsite\Excel\Facades\Excel;

class PartNoMawarController extends Controller
{
    public function index()
    {
        $parts = PartNoMawar::latest()->get();

        return view('part-no-mawars.index', compact('parts'));
    }

    public function store(Request $request)
    {
        PartNoMawar::create([
            'part_no' => strtoupper($request->part_no),
            'harga_pabrik' => $request->harga_pabrik,
            'harga_mawar' => $request->harga_mawar,
        ]);

        return redirect()->route('part-no-mawars.index')
            ->with('success', 'Data Part No Mawar berhasil ditambahkan.');
    }

    public function update(Request $request, PartNoMawar $partNoMawar)
    {
        $partNoMawar->update([
            'part_no' => strtoupper($request->part_no),
            'harga_pabrik' => $request->harga_pabrik,
            'harga_mawar' => $request->harga_mawar,
        ]);

        return redirect()->route('part-no-mawars.index')
            ->with('success', 'Data Part No Mawar berhasil diperbarui.');
    }

    public function destroy(PartNoMawar $partNoMawar)
    {
        $partNoMawar->delete();

        return redirect()->route('part-no-mawars.index')
            ->with('success', 'Data Part No Mawar berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv,txt'
        ]);

        Excel::import(new PartNoMawarsImport, $request->file('file'));

        return redirect()->route('part-no-mawars.index')
            ->with('success', 'Data Part No Mawar berhasil diimport.');
    }
}