<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\OgiCheckingProcess;
use Carbon\Carbon;

class SettingController extends Controller
{
    public function index()
    {
        $periods = Setting::orderByDesc('tanggal_awal')->get();

        $checkingProcesses = OgiCheckingProcess::orderBy('tipe', 'asc')
            ->orderBy('nama_proses', 'asc')
            ->get();

        $holidays = \App\Models\PeriodHoliday::orderBy('tanggal_libur', 'asc')
            ->get();

        return view('settings.index', compact(
            'periods',
            'checkingProcesses',
            'holidays'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_periode' => 'required',
            'tanggal_awal' => 'required',
            'tanggal_akhir' => 'required',
        ]);

        $tanggalAwal = Carbon::createFromFormat('d-m-Y', $request->tanggal_awal)->format('Y-m-d');
        $tanggalAkhir = Carbon::createFromFormat('d-m-Y', $request->tanggal_akhir)->format('Y-m-d');

        Setting::create([
            'nama_periode' => $request->nama_periode,
            'tanggal_awal' => $tanggalAwal,
            'tanggal_akhir' => $tanggalAkhir,
            'is_active' => false,
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Periode berhasil ditambahkan.');
    }

    public function activate($id)
    {
        Setting::query()->update(['is_active' => false]);

        Setting::where('id', $id)->update(['is_active' => true]);

        return redirect()->route('settings.index')
            ->with('success', 'Periode berhasil diaktifkan.');
    }

    public function destroy($id)
    {
        Setting::findOrFail($id)->delete();

        return redirect()->route('settings.index')
            ->with('success', 'Periode berhasil dihapus.');
    }
}