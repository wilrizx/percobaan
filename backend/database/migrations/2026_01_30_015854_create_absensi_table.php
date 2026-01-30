<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('SG15173D', function (Blueprint $table) {
            $table->string('uuid')->unique();
            $table->string("tanggal");
            $table->string('karyawan_uuid');
            $table->string("id_karyawan");
            $table->string("nama_karyawan");
            $table->string("divisi_karyawan")->nullable();
            $table->string("jabatan_karyawan")->nullable(); 
            $table->string("shift");
            $table->string("masuk");
            $table->string("keluar");
            $table->string("late")->nullable();
            $table->string("overtime")->nullable();
            $table->string("status");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
