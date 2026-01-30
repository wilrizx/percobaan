<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SG1A3263 extends Model
{
    use HasFactory;

    protected $table = 'SG1A3263';
    protected $primaryKey = 'id'; // atau 'id'
    public $timestamps = false;
    protected $guarded = [];

    protected $fillable = [
        'id',
        'id_karyawan',
        'nama_karyawan',
        'jabatan',
        'status',
        'masuk',
        'keluar',
    ];
    
}
