<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class PartNoMawarsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows->skip(1) as $row) {
            $partNo = trim((string) ($row[0] ?? ''));

            if ($partNo === '') {
                continue;
            }

            DB::table('part_no_mawars')->updateOrInsert(
                [
                    'part_no' => strtoupper($partNo),
                ],
                [
                    'harga_pabrik' => $row[1] ?? null,
                    'harga_mawar' => $row[2] ?? null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}