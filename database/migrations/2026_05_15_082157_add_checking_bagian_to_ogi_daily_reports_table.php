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
        Schema::table('ogi_daily_reports', function (Blueprint $table) {
            $table->string('checking_bagian')->nullable()->after('nup_record_id');
        });
    }

    public function down()
    {
        Schema::table('ogi_daily_reports', function (Blueprint $table) {
            $table->dropColumn('checking_bagian');
        });
    }
};
