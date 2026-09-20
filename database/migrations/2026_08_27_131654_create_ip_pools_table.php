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
        Schema::create('ip_pools', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->string('name');
            $table->string('cidr');
            $table->text('description')->nullable();

            // Network Information
            $table->string('gateway')->nullable();
            $table->text('dns_servers')->nullable();
            $table->unsignedBigInteger('vlan_id')->nullable();

            // Status
            $table->enum('status', [
                'active',
                'inactive',
                'exhausted',
            ])->default('active');

            // Notes
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('name');
            $table->index('cidr');
            $table->index('status');
            $table->index('vlan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_pools');
    }
};
