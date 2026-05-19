<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartNoMawar extends Model
{
    protected $fillable = [
        'part_no',
        'harga_pabrik',
        'harga_mawar',
    ];
}