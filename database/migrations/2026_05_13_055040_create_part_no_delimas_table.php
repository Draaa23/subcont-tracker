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
        Schema::create('part_no_delimas', function (Blueprint $table) {
            $table->id();
            $table->string('part_no');
            $table->decimal('harga_pabrik', 10, 2)->nullable();
            $table->decimal('harga_delima', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('part_no_delimas');
    }
};
