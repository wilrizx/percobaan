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
        Schema::create('SG1A3263', function (Blueprint $table) {
            $table->uuid();
            $table->bigInteger("id_karyawan");
            $table->string('nama_karyawan');
            $table->string("jabatan");
            $table->string("status");
            $table->timestamp("masuk");
            $table->timestamp("keluar");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('SG1A3263');
    }
};
