<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OgiOperator;

class OgiDailyReport extends Model
{
    protected $fillable = [
        'nup_record_id',
        'checking_bagian',
        'operator_id',
        'tgl_ogi',
        'qty_cek',
        'jumlah_op',
        'qty_ogi_per_op',
        'jam_mulai',
        'jam_selesai',
        'waktu_ogi',
        'waktu_jeda',
        'keterangan',
    ];

    public function nupRecord()
    {
        return $this->belongsTo(NupRecord::class);
    }

    public function operator()
    {
        return $this->belongsTo(OgiOperator::class, 'operator_id');
    }
}