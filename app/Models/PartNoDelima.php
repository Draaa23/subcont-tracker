<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartNoDelima extends Model
{
    protected $fillable = [
        'part_no',
        'harga_pabrik',
        'harga_delima',
        'std_waktu',
    ];
}