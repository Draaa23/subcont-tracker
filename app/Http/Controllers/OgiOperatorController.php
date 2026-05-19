<?php

namespace App\Http\Controllers;

use App\Models\OgiOperator;
use App\Imports\OgiOperatorsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class OgiOperatorController extends Controller
{
    public function index()
    {
        $operators = OgiOperator::latest()->get();

        return view('ogi-operators.index', compact('operators'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_operator' => 'required',
        ]);

        OgiOperator::create([
            'nama_operator' => strtoupper($request->nama_operator),
        ]);

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_operator' => 'required',
        ]);

        $operator = OgiOperator::findOrFail($id);

        $operator->update([
            'nama_operator' => strtoupper($request->nama_operator),
        ]);

        return redirect()->back();
    }

    public function destroy($id)
    {
        OgiOperator::findOrFail($id)->delete();

        return redirect()->back();
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new OgiOperatorsImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data Operator OGI berhasil diimport.');
    }
}