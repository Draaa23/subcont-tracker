<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finishing_daily_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('subcont_id')->nullable();
            $table->string('nup');
            $table->string('part_no')->nullable();
            $table->integer('qty')->nullable();
            $table->date('tgl_cek')->nullable();
            $table->string('nama_op')->nullable();
            $table->integer('qty_cek')->nullable();
            $table->integer('jumlah_op')->nullable();
            $table->integer('qty_cek_op')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finishing_daily_reports');
    }
};