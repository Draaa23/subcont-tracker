<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NupRecord extends Model
{
    protected $fillable = [
        'subcont_id',
        'sumber',
        'nup',
        'part_no',
        'ok_qty',
        'tgl_masuk',
    ];

    public function ogiDailyReports()
    {
        return $this->hasMany(OgiDailyReport::class);
    }
}