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
        Schema::create('ip_addresses', function (Blueprint $table) {
            $table->id();

            // IP Pool
            $table->foreignId('ip_pool_id')
                ->nullable()
                ->constrained('ip_pools')
                ->nullOnDelete();

            // IP Address Information
            $table->string('address', 45)->unique();

            // Status
            $table->enum('status', [
                'available',
                'assigned',
                'reserved',
                'disabled',
            ])->default('available');

            // Assignment Information
            $table->unsignedBigInteger('assigned_asset_id')->nullable();

            // Optional Information
            $table->string('hostname')->nullable();
            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('ip_pool_id');
            $table->index('status');
            $table->index('assigned_asset_id');
            $table->index('hostname');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_addresses');
    }
};
