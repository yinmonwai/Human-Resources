<?php

use App\Models\Office;
use App\Models\Payscale;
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
        Schema::create('office_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Office::class)->nullable()->nullOnDelete();
            $table->foreignIdFor(Payscale::class)->nullable()->nullOnDelete();
            $table->date('salary_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_salaries');
    }
};
