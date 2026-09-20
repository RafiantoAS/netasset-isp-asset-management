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
        Schema::create('asns', function (Blueprint $table) {
            $table->id();

            // Core Information
            $table->unsignedBigInteger('asn')->unique();
            $table->string('name');

            // Organization Information
            $table->string('organization')->nullable();

            // Network Information
            $table->string('description')->nullable();

            // Status
            $table->enum('status', [
                'active',
                'inactive',
            ])->default('active');

            // Notes
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('asn');
            $table->index('name');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asns');
    }
};
