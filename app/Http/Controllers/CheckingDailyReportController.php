<?php

namespace App\Http\Controllers;

use App\Models\CheckingDailyReport;
use App\Models\InlineMawarRecord;
use App\Models\NupRecord;
use App\Models\Operator;
use Illuminate\Http\Request;

class CheckingDailyReportController extends Controller
{
    public function index()
    {
        $nups = NupRecord::all();
        $operators = Operator::all();

        $reports = CheckingDailyReport::with([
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

        return view('checking-daily-reports.index', compact(
            'nups',
            'operators',
            'reports',
            'nupSources',
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nup_record_id' => 'required',
            'operator_id' => 'required',
            'tgl_cek' => 'required|date',
            'qty_cek' => 'required|integer|min:1',
            'jumlah_op' => 'required|integer|min:1',
        ]);

        $tglCek = \Carbon\Carbon::createFromFormat('d-m-Y', $request->tgl_cek)->format('Y-m-d');

        $nupRecord = NupRecord::find($request->nup_record_id);

        if (!$nupRecord) {
            return redirect()->route('checking-daily-reports.index')
                ->with('error', 'Data NUP tidak ditemukan.');
        }

        $batasQty = $nupRecord->ok_qty;

        $totalQtySebelumnya = CheckingDailyReport::where('nup_record_id', $request->nup_record_id)
            ->sum('qty_cek');

        $totalSetelahInput = $totalQtySebelumnya + $request->qty_cek;

        if ($totalSetelahInput > $batasQty) {
            return redirect()->route('checking-daily-reports.index')
                ->with('error', 'QTY melebihi batas surat jalan. Sisa QTY yang dapat diinput hanya ' . ($batasQty - $totalQtySebelumnya) . ' pcs.');
        }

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
            $qtyCekPerOpFinal = $qtyDasar;

            if (in_array($index, $randomIndexTambahan)) {
                $qtyCekPerOpFinal += 1;
            }

            CheckingDailyReport::create([
                'nup_record_id' => $request->nup_record_id,
                'operator_id' => $operatorId,
                'tgl_cek' => $tglCek,
                'qty_cek' => $request->qty_cek,
                'jumlah_op' => $request->jumlah_op,
                'qty_cek_per_op' => $qtyCekPerOpFinal,
            ]);
        }

        return redirect()->route('checking-daily-reports.index')
            ->with('success', 'Laporan checking berhasil ditambahkan.');
    }

    public function update(Request $request, CheckingDailyReport $checkingDailyReport)
    {
        $request->validate([
            'nup_record_id' => 'required',
            'operator_id' => 'required',
            'tgl_cek' => 'required',
            'qty_cek' => 'required|integer|min:1',
            'jumlah_op' => 'required|integer|min:1',
        ]);

        $nupRecord = NupRecord::find($request->nup_record_id);

        if (!$nupRecord) {
            return redirect()->route('checking-daily-reports.index')
                ->with('error', 'Data NUP tidak ditemukan.');
        }

        $batasQty = $nupRecord->ok_qty;

        $totalQtySebelumnya = CheckingDailyReport::where('nup_record_id', $request->nup_record_id)
            ->where('id', '!=', $checkingDailyReport->id)
            ->sum('qty_cek');

        $totalSetelahInput = $totalQtySebelumnya + $request->qty_cek;

        if ($totalSetelahInput > $batasQty) {
            return redirect()->route('checking-daily-reports.index')
                ->with('error', 'QTY melebihi batas surat jalan. Sisa QTY yang dapat diinput hanya ' . ($batasQty - $totalQtySebelumnya) . ' pcs.');
        }

        $qtyCekPerOp = floor($request->qty_cek / $request->jumlah_op);

        $checkingDailyReport->update([
            'nup_record_id' => $request->nup_record_id,
            'operator_id' => $request->operator_id,
            'tgl_cek' => $request->tgl_cek,
            'qty_cek' => $request->qty_cek,
            'jumlah_op' => $request->jumlah_op,
            'qty_cek_per_op' => $qtyCekPerOp,
        ]);

        return redirect()->route('checking-daily-reports.index')
            ->with('success', 'Laporan checking berhasil diperbarui.');
    }

    public function destroy(CheckingDailyReport $checkingDailyReport)
    {
        $checkingDailyReport->delete();

        return redirect()->route('checking-daily-reports.index')
            ->with('success', 'Laporan checking berhasil dihapus.');
    }

    public function edit($id)
    {
        $report = CheckingDailyReport::findOrFail($id);

        $nupRecords = collect();
        $operators = Operator::all();

        return view('checking-daily-reports.edit', compact('report', 'nupRecords', 'operators'));
    }
}