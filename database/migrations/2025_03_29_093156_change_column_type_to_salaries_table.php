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
        Schema::table('salaries', function (Blueprint $table) {
            $table->float('addition',10,2)->nullable()->change();
            $table->float('addition_education',10,2)->nullable()->change();
            $table->float('addition_ration',10,2)->nullable()->change();
            $table->float('deduction',10,2)->nullable()->change();
            $table->float('deduction_insurance',10,2)->nullable()->change();
            $table->float('deduction_tax',10,2)->nullable()->change();
            $table->float('actual_salary',10,2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salaries', function (Blueprint $table) {
            //
        });
    }
};
