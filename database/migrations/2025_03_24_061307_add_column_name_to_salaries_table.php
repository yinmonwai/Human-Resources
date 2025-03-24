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
            $table->date('current_salary_from_date')->nullable();
            $table->date('current_salary_to_date')->nullable();
            $table->date('before_increment_from_date')->nullable();
            $table->date('before_increment_to_date')->nullable();
            $table->date('before_promotion_from_date')->nullable();
            $table->date('before_promotion_to_date')->nullable();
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
