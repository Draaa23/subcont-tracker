<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'payroll_periods';

    protected $fillable = [
        'nama_periode',
        'tanggal_awal',
        'tanggal_akhir',
        'is_active',
    ];
}