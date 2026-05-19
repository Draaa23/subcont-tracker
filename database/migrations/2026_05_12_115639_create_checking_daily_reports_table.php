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
        Schema::create('checking_daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nup_record_id')->constrained()->onDelete('cascade');
            $table->foreignId('operator_id')->constrained()->onDelete('cascade');
            $table->date('tgl_cek');
            $table->integer('qty_cek');
            $table->integer('jumlah_op');
            $table->integer('qty_cek_per_op');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checking_daily_reports');
    }
};
