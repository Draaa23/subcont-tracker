<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodHoliday extends Model
{
    protected $fillable = [
        'tanggal_libur',
        'keterangan',
    ];
}