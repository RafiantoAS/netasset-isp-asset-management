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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();

            // =========================
            // CORE ASSET IDENTITY
            // =========================
            $table->string('asset_code', 50)->unique();
            $table->string('name', 255);

            // Physical / Logical
            $table->string('asset_class', 50)->default('physical');

            // Router / Switch / Server / OLT / Equipment
            $table->string('asset_type', 100);

            // =========================
            // ASSET INFORMATION
            // =========================
            $table->string('serial_number', 255)->nullable()->unique();

            /*
             * Lifecycle status:
             * planned
             * active
             * maintenance
             * retired
             */
            $table->string('status', 50)->default('active');

            // =========================
            // RELATIONSHIPS
            // =========================
            $table->foreignId('location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();

            $table->foreignId('provider_id')
                ->nullable()
                ->constrained('providers')
                ->nullOnDelete();

            // =========================
            // DESCRIPTION
            // =========================
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
