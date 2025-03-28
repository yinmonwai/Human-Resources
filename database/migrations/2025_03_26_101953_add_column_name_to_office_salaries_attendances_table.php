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
        Schema::table('office_salaries_attendances', function (Blueprint $table) {
            $table->float('yangon', 10,2)->nullable();
            $table->float('npt' ,10,2)->nullable();
            $table->float('mdy' ,10,2)->nullable();
            $table->float('shan' ,10,2)->nullable();
            $table->float('mom' ,10,2)->nullable();
            $table->float('aya' ,10,2)->nullable();
            $table->float('sagaing' ,10,2)->nullable();
            $table->float('tanintharyi' ,10,2)->nullable();
            $table->float('kayin' ,10,2)->nullable();
            $table->float('bago' ,10,2)->nullable();
            $table->float('magway' ,10,2)->nullable();
            $table->float('kayar' ,10,2)->nullable();
            $table->float('kachin' ,10,2)->nullable();
            $table->float('Rakhine' ,10,2)->nullable();
            $table->float('Chin' ,10,2)->nullable();
            $table->float('totla', 10,2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('office_salaries_attendances', function (Blueprint $table) {
            //
        });
    }
};
