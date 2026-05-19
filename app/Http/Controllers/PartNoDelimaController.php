<?php

namespace App\Http\Controllers;

use App\Models\PartNoDelima;
use Illuminate\Http\Request;
use App\Imports\PartNoDelimasImport;
use Maatwebsite\Excel\Facades\Excel;

class PartNoDelimaController extends Controller
{
    public function index()
    {
        $parts = PartNoDelima::latest()->get();

        return view('part-no-delimas.index', compact('parts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'part_no' => 'required',
            'harga_pabrik' => 'nullable|numeric',
            'harga_delima' => 'nullable|numeric',
            'std_waktu' => 'nullable|numeric',
        ]);

        PartNoDelima::create([
            'part_no' => $request->part_no,
            'harga_pabrik' => $request->harga_pabrik,
            'harga_delima' => $request->harga_delima,
            'std_waktu' => $request->std_waktu,
        ]);

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'part_no' => 'required',
            'harga_pabrik' => 'nullable|numeric',
            'harga_delima' => 'nullable|numeric',
        ]);

        $part = PartNoDelima::findOrFail($id);

        $part->update([
            'part_no' => $request->part_no,
            'harga_pabrik' => $request->harga_pabrik,
            'harga_delima' => $request->harga_delima,
            'std_waktu' => $request->std_waktu,
        ]);

        return redirect()->back();
    }

    public function destroy($id)
    {
        PartNoDelima::findOrFail($id)->delete();

        return redirect()->back();
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]); 

        Excel::import(new PartNoDelimasImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data Part No Delima berhasil diimport.');
    }
}