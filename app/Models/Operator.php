<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Subcont;

class Operator extends Model
{
    protected $fillable = [
        'nama_operator',
        'subcont_id',
    ];

    public function ogiDailyReports()
    {
        return $this->hasMany(OgiDailyReport::class);
    }

    public function subcont()
    {
        return $this->belongsTo(Subcont::class);
    }
}