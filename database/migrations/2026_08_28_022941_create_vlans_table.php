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
        Schema::create('vlans', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->unsignedInteger('vlan_id')->unique();
            $table->string('name');
            $table->string('description')->nullable();

            // Network Information
            $table->string('network')->nullable();
            $table->string('gateway')->nullable();

            // Status
            $table->enum('status', [
                'active',
                'inactive',
            ])->default('active');

            // Notes
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('name');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vlans');
    }
};
