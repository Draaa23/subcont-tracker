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
        Schema::create('part_no_mawars', function (Blueprint $table) {
            $table->id();
            $table->string('part_no')->unique();
            $table->decimal('harga_pabrik', 12, 2)->nullable();
            $table->decimal('harga_mawar', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('part_no_mawars');
    }
};
