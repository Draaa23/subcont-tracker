<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;

class NupRecordsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $data = [];

        foreach ($rows->skip(1) as $row) {

            // Kalau export dari Query 2026: NUP | PART NO | OK | Tgl Masuk
            $nup = $row[0] ?? null;
            $partNo = $row[1] ?? null;
            $okQty = $row[2] ?? null;
            $tglMasuk = $row[3] ?? null;

            if (empty($nup) && empty($partNo) && empty($okQty)) {
                continue;
            }

            if (is_numeric($tglMasuk)) {
                $tglMasuk = Date::excelToDateTimeObject($tglMasuk)->format('Y-m-d');
            } else {
                $tglMasuk = date('Y-m-d', strtotime($tglMasuk));
            }

            $data[] = [
                'nup' => preg_replace('/\.0$/', '', trim((string) $nup)),
                'part_no' => trim((string) $partNo),
                'ok_qty' => (int) str_replace([',', '.00'], '', $okQty),
                'tgl_masuk' => $tglMasuk,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($data) >= 1000) {
                DB::table('nup_records')->insert($data);
                $data = [];
            }
        }

        if (!empty($data)) {
            DB::table('nup_records')->insert($data);
        }
    }
}