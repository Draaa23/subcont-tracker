<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class OgiOperatorsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows->skip(1) as $row) {

            // Format Excel/CSV:
            // NAMA OPERATOR
            $namaOperator = trim((string) ($row[0] ?? ''));

            if ($namaOperator === '') {
                continue;
            }

            DB::table('ogi_operators')->updateOrInsert(
                [
                    'nama_operator' => strtoupper($namaOperator),
                ],
                [
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}