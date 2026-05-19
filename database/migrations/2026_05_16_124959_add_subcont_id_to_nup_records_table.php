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
        Schema::table('nup_records', function (Blueprint $table) {
            $table->unsignedBigInteger('subcont_id')->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('nup_records', function (Blueprint $table) {
            $table->dropColumn('subcont_id');
        });
    }
};
