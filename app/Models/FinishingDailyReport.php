<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinishingDailyReport extends Model
{
    protected $fillable = [
        'subcont_id',
        'nup',
        'part_no',
        'qty',
        'tgl_cek',
        'nama_op',
        'qty_cek',
        'jumlah_op',
        'qty_cek_op',
    ];
}