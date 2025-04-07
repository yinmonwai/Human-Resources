<?php

use App\Models\MenPower;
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
        Schema::table('payscales', function (Blueprint $table) {
           $table->foreignIdFor(MenPower::class)->nullable()->nullOnDelete();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payscales', function (Blueprint $table) {
            $table->foreignIdFor(MenPower::class)->nullable()->nullOnDelete();
        });
    }
};
