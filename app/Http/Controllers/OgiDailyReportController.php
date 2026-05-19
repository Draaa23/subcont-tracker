<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OgiDailyReport;
use App\Models\NupRecord;
use App\Models\OgiOperator;
use App\Models\InlineMawarRecord;
use App\Models\OgiCheckingProcess;


class OgiDailyReportController extends Controller
{
    public function index()
    {
        $nups = NupRecord::all();
        $operators = OgiOperator::orderBy('nama_operator', 'asc')->get();
        $checkingProcesses = OgiCheckingProcess::orderBy('nama_proses', 'asc')->get();

        $reports = OgiDailyReport::with([
            'nupRecord',
            'operator'
        ])->latest()->get();

        $nupSources = collect();

        foreach (NupRecord::all() as $nup) {
            $nupSources->push([
                'source' => 'pabrik',
                'id' => $nup->id,
                'nup' => $nup->nup,
                'part_no' => $nup->part_no,
                'qty' => $nup->ok_qty,
            ]);
        }

        foreach (InlineMawarRecord::all() as $inline) {
            $nupSources->push([
                'source' => 'inline',
                'id' => $inline->id,
                'nup' => $inline->nup,
                'part_no' => $inline->part_no,
                'qty' => $inline->qty,
            ]);
        }

        return view('ogi-daily-reports.index', compact(
            'nups',
            'operators',
            'reports',
            'nupSources',
            'checkingProcesses'
        ));
    }

    public function store(Request $request)
    {

    $request->validate([
        'nup_record_id' => 'required|exists:nup_records,id',
        'checking_bagian' => 'required|string',
        'operator_id' => 'required|exists:ogi_operators,id',
        'tgl_ogi' => 'required',
        'qty_cek' => 'required|numeric|min:1',
        'jumlah_op' => 'required|numeric|min:1',
        'jam_mulai' => 'required|date_format:H:i',
        'jam_selesai' => 'required|date_format:H:i',
    ]);

        if ($request->jam_selesai <= $request->jam_mulai) {
            return back()->with('error', 'Jam selesai harus lebih besar dari jam mulai');
        }

        $jamMulai = strtotime($request->jam_mulai);
        $jamSelesai = strtotime($request->jam_selesai);

        $selisihJam = ($jamSelesai - $jamMulai) / 3600;

        $tglOgi = \Carbon\Carbon::createFromFormat('d-m-Y', $request->tgl_ogi)->format('Y-m-d');    
        
        $operatorIds = [$request->operator_id];

        if ($request->has('operator_id_extra')) {
            foreach ($request->operator_id_extra as $extraOperatorId) {
                if (!empty($extraOperatorId)) {
                    $operatorIds[] = $extraOperatorId;
                }
            }
        }

        $jumlahOperator = count($operatorIds);

        $qtyDasar = intdiv((int) $request->qty_cek, $jumlahOperator);
        $sisaQty = (int) $request->qty_cek % $jumlahOperator;

        $randomIndexTambahan = [];

        if ($sisaQty > 0) {
            $randomIndexTambahan = array_rand($operatorIds, $sisaQty);

            if (!is_array($randomIndexTambahan)) {
                $randomIndexTambahan = [$randomIndexTambahan];
            }
        }

        foreach ($operatorIds as $index => $operatorId) {

            $qtyOgiPerOpFinal = $qtyDasar;

            if (in_array($index, $randomIndexTambahan)) {
                $qtyOgiPerOpFinal += 1;
            }

            OgiDailyReport::create([
                'nup_record_id' => $request->nup_record_id,
                'checking_bagian' => $request->checking_bagian,
                'operator_id' => $operatorId,
                'tgl_ogi' => $tglOgi,
                'qty_cek' => $request->qty_cek,
                'jumlah_op' => $request->jumlah_op,
                'qty_ogi_per_op' => $qtyOgiPerOpFinal,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'waktu_ogi' => $selisihJam,
                'waktu_jeda' => $request->waktu_jeda ?? 0,
                'keterangan' => $request->keterangan,
            ]);
        }

        return redirect()->route('ogi-daily-reports.index')
            ->with('success', 'Laporan OGI berhasil ditambahkan.');
    }

    public function update(Request $request, OgiDailyReport $ogiDailyReport)
    {
        $request->validate([
            'nup_record_id' => 'required|exists:nup_records,id',
            'checking_bagian' => 'required|string',
            'operator_id' => 'required|exists:ogi_operators,id',
            'tgl_ogi' => 'required',
            'qty_cek' => 'required|numeric|min:1',
            'jumlah_op' => 'required|numeric|min:1',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
        ]);
        $qtyOgiPerOp = 0;

        if ($request->jumlah_op > 0) {
            $qtyOgiPerOp = floor($request->qty_cek / $request->jumlah_op);
        }

        $jamMulai = strtotime($request->jam_mulai);
        $jamSelesai = strtotime($request->jam_selesai);

        $selisihJam = ($jamSelesai - $jamMulai) / 3600;

        $tglOgi = \Carbon\Carbon::createFromFormat('d-m-y', $request->tgl_ogi)->format('Y-m-d');

        $ogiDailyReport->update([
            'nup_record_id' => $request->nup_record_id,
            'checking_bagian' => $request->checking_bagian,
            'operator_id' => $request->operator_id,
            'tgl_ogi' => $tglOgi,
            'qty_cek' => $request->qty_cek,
            'jumlah_op' => $request->jumlah_op,
            'qty_ogi_per_op' => $qtyOgiPerOp,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'waktu_ogi' => $selisihJam,
            'waktu_jeda' => $request->waktu_jeda ?? 0,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('ogi-daily-reports.index')
            ->with('success', 'Laporan OGI berhasil diperbarui.');
    }
    
    public function destroy(OgiDailyReport $ogiDailyReport)
    {
        $ogiDailyReport->delete();

        return redirect()->route('ogi-daily-reports.index')
            ->with('success', 'Laporan OGI berhasil dihapus.');
    }
}