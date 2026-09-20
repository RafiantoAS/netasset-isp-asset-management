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
        Schema::create('switches', function (Blueprint $table) {
            $table->id();

            // Relation to core asset
            $table->foreignId('asset_id')
                ->constrained('assets')
                ->cascadeOnDelete();

            // Basic information
            $table->string('hostname')->nullable();
            $table->string('vendor')->nullable();
            $table->string('model')->nullable();
            $table->string('part_number')->nullable();

            // Network identity
            $table->string('management_ip')->nullable();
            $table->string('mac_address')->nullable();

            // Physical placement
            $table->string('rack')->nullable();
            $table->string('rack_u')->nullable();

            // Switch-specific information
            $table->string('switch_role')->nullable();
            $table->string('operational_status')->default('up');

            // Operating system
            $table->string('os')->nullable();
            $table->string('os_version')->nullable();

            // Additional information
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('switches');
    }
};
