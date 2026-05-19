<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class OperatorsImport implements ToCollection
{
    protected $subcontId;

    public function __construct($subcontId)
    {
        $this->subcontId = $subcontId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows->skip(1) as $row) {

            // Format CSV/Excel: NAMA
            $operatorName = trim((string) ($row[0] ?? ''));

            if ($operatorName === '') {
                continue;
            }

            DB::table('operators')->updateOrInsert(
                [
                    'subcont_id' => $this->subcontId,
                    'nama_operator' => strtoupper($operatorName),
                ],
                [
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}