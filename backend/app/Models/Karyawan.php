<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'SG1A3263';

    protected $fillable = [
        'id',
        'tanggal',
        'nama_karyawan',
    ];
    
}
