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
        Schema::create('helmet_logs', function (Blueprint $table) {
            $table->id();
            $table->string('lock_status')->nullable();     // LOCKED / UNLOCKED
            $table->boolean('helmet_worn')->default(false);
            $table->float('temperature')->nullable();
            $table->float('humidity')->nullable();
            $table->boolean('accident_detected')->default(false);
            $table->double('latitude', 15, 8)->nullable();
            $table->double('longitude', 15, 8)->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('helmet_logs');
    }
};
