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
        Schema::table('office_salaries', function (Blueprint $table) {
            $table->float('yangon', 10,4)->nullable()->change();
            $table->float('npt' ,10,4)->nullable()->change();
            $table->float('mdy' ,10,4)->nullable()->change();
            $table->float('shan' ,10,4)->nullable()->change();
            $table->float('mon' ,10,4)->nullable()->change();
            $table->float('aya' ,10,4)->nullable()->change();
            $table->float('sagaing' ,10,4)->nullable()->change();
            $table->float('tanintharyi' ,10,4)->nullable()->change();
            $table->float('kayin' ,10,4)->nullable()->change();
            $table->float('bago' ,10,4)->nullable()->change();
            $table->float('magway' ,10,4)->nullable()->change();
            $table->float('kayar' ,10,4)->nullable()->change();
            $table->float('kachin' ,10,4)->nullable()->change();
            $table->float('rakhine' ,10,4)->nullable()->change();
            $table->float('chin' ,10,4)->nullable()->change();
            $table->float('ho' ,10,4)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('office_salaries', function (Blueprint $table) {
            //
        });
    }
};
