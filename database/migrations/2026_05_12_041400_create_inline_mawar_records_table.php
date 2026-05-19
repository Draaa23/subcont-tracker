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
        Schema::create('inline_mawar_records', function (Blueprint $table) {
            $table->id();
            $table->string('nup');
            $table->string('part_no');
            $table->integer('qty');
            $table->date('tgl_surat_jalan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inline_mawar_records');
    }
};
