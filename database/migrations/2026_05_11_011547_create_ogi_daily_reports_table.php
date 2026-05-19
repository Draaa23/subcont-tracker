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
        Schema::create('ogi_daily_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('nup_record_id')->constrained()->onDelete('cascade');

            $table->foreignId('operator_id')->constrained()->onDelete('cascade');

            $table->date('tgl_ogi');

            $table->integer('qty_cek');

            $table->integer('jumlah_op');

            $table->integer('qty_ogi_per_op');

            $table->time('jam_mulai');

            $table->time('jam_selesai');

            $table->string('waktu_ogi');

            $table->integer('waktu_jeda')->default(0);

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ogi_daily_reports');
    }
};
