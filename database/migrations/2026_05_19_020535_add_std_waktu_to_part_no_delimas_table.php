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
        Schema::table('part_no_delimas', function (Blueprint $table) {

            $table->decimal('std_waktu', 8, 2)
                  ->nullable()
                  ->after('harga_delima');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('part_no_delimas', function (Blueprint $table) {

            $table->dropColumn('std_waktu');

        });
    }
};