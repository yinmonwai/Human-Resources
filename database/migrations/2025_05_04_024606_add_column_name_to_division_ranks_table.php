<?php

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
        Schema::table('division_ranks', function (Blueprint $table) {
            $table->foreignIdFor(Payscale::class)->nullable()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('division_ranks', function (Blueprint $table) {
            $table->unsignedBigInteger('payscale_id')->nullable();
            $table->foreign('payscale_id')->references('id')->on('payscales')->onDelete('set null');
        });
    }
};
