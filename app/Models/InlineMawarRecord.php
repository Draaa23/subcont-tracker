<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InlineMawarRecord extends Model
{
    protected $fillable = [
        'nup',
        'part_no',
        'qty',
        'tgl_surat_jalan',
        'keterangan',
    ];
}