<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ogi_daily_reports', function (Blueprint $table) {
            $table->dropForeign(['operator_id']);

            $table->foreign('operator_id')
                ->references('id')
                ->on('ogi_operators')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('ogi_daily_reports', function (Blueprint $table) {
            $table->dropForeign(['operator_id']);

            $table->foreign('operator_id')
                ->references('id')
                ->on('operators')
                ->onDelete('cascade');
        });
    }
};