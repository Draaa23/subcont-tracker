<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckingDailyReport extends Model
{
    protected $fillable = [
        'nup_record_id',
        'operator_id',
        'tgl_cek',
        'qty_cek',
        'jumlah_op',
        'qty_cek_per_op',
    ];

    public function nupRecord()
    {
        return $this->belongsTo(NupRecord::class);
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}