<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('ogi_checking_processes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_proses');
            $table->enum('tipe', ['utama', 'tambahan'])->default('utama');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ogi_checking_processes');
    }
};
