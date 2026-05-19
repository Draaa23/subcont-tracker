<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OgiCheckingProcess;

class OgiCheckingProcessController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_proses' => 'required|string|max:255',
            'tipe' => 'required|in:utama,tambahan',
        ]);

        OgiCheckingProcess::create([
            'nama_proses' => $request->nama_proses,
            'tipe' => $request->tipe,
        ]);

        return back();
    }

    public function destroy($id)
    {
        OgiCheckingProcess::findOrFail($id)->delete();

        return back();
    }
}