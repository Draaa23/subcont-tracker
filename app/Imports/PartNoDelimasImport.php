<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class PartNoDelimasImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows->skip(1) as $row) {

            // Format Excel:
            // ID | PART NO | HARGA PABRIK | HARGA DELIMA | STANDAR WAKTU

            $partNo = trim((string) ($row[1] ?? ''));
            $hargaPabrik = $row[2] ?? null;
            $hargaDelima = $row[3] ?? null;
            $stdWaktu = $row[4] ?? null;

            if ($partNo === '') {
                continue;
            }

            DB::table('part_no_delimas')->updateOrInsert(
                [
                    'part_no' => $partNo,
                ],
                [
                    'harga_pabrik' => $hargaPabrik !== null && $hargaPabrik !== ''
                        ? (float) $hargaPabrik
                        : null,

                    'harga_delima' => $hargaDelima !== null && $hargaDelima !== ''
                        ? (float) $hargaDelima
                        : null,

                    'std_waktu' => $stdWaktu !== null && $stdWaktu !== ''
                        ? (float) $stdWaktu
                        : null,

                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}