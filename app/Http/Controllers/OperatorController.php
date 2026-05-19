<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Operator;
use App\Models\Subcont;
use App\Imports\OperatorsImport;
use Maatwebsite\Excel\Facades\Excel;

class OperatorController extends Controller
{
    public function index()
    {
        $activeSubcontId = session('subcont_id');

        $subcont = Subcont::find($activeSubcontId);

        $subconts = $subcont ? collect([$subcont]) : collect();

        $operators = $subcont
            ? Operator::where('subcont_id', $subcont->id)->latest()->get()
            : collect();

        return view('operators.index', compact('operators', 'subconts'));
    }

    public function store(Request $request)
    {
        $activeSubcontId = session('subcont_id');

        $subcont = Subcont::find($activeSubcontId);

        if (!$subcont) {
            return redirect('/operators')
                ->with('error', 'Subcont aktif tidak ditemukan di database.');
        }

        Operator::create([
            'subcont_id' => $subcont->id,
            'nama_operator' => strtoupper($request->nama_operator),
        ]);

        return redirect('/operators')
            ->with('success', 'Data operator berhasil ditambahkan.');
    }

    public function update(Request $request, Operator $operator)
    {
        $operator->update([
            'subcont_id' => $request->subcont_id,
            'nama_operator' => strtoupper($request->nama_operator),
        ]);

        return redirect('/operators')
            ->with('success', 'Data operator berhasil diperbarui.');
    }

    public function destroy(Operator $operator)
    {
        $operator->delete();

        return redirect('/operators')
            ->with('success', 'Data operator berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        $activeSubcontId = session('subcont_id');

        $subcont = Subcont::find($activeSubcontId);

        if (!$subcont) {
            return redirect('/operators')
                ->with('error', 'Subcont aktif tidak ditemukan di database.');
        }

        Excel::import(new OperatorsImport($subcont->id), $request->file('file'));

        return redirect()->back()->with('success', 'Data operator berhasil diimport.');
    }
}