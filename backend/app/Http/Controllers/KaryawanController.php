<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\SG1A3263;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    
    {
        $karyawan = SG1A3263::all();

        return response()->json([
            'data' => $karyawan
        ]);
    }
    //
}
