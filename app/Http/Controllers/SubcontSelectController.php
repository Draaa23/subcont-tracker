<?php

namespace App\Http\Controllers;

use App\Models\Subcont;
use Illuminate\Http\Request;

class SubcontSelectController extends Controller
{
    public function index()
    {
        $subconts = Subcont::all();

        return view('select-subcont', compact('subconts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subcont_id' => 'required|exists:subconts,id',
        ]);

        session([
            'subcont_id' => $request->subcont_id,
        ]);

        return redirect()->route('dashboard');
    }
}