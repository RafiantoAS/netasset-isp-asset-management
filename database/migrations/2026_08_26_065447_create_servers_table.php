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
        Schema::create('servers', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | CORE ASSET
            |--------------------------------------------------------------------------
            */

            $table->foreignId('asset_id')
                ->unique()
                ->constrained('assets')
                ->cascadeOnDelete();


            /*
            |--------------------------------------------------------------------------
            | BASIC INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('hostname')->nullable();
            $table->string('vendor')->nullable();
            $table->string('model')->nullable();


            /*
            |--------------------------------------------------------------------------
            | COMPUTE
            |--------------------------------------------------------------------------
            */

            $table->string('cpu')->nullable();
            $table->unsignedInteger('cpu_cores')->nullable();
            $table->string('ram')->nullable();
            $table->string('storage')->nullable();

            $table->string('raid')->nullable();


            /*
            |--------------------------------------------------------------------------
            | OPERATING SYSTEM
            |--------------------------------------------------------------------------
            */

            $table->string('os')->nullable();
            $table->string('os_version')->nullable();


            /*
            |--------------------------------------------------------------------------
            | NETWORK
            |--------------------------------------------------------------------------
            */

            $table->ipAddress('management_ip')->nullable();


            /*
            |--------------------------------------------------------------------------
            | PHYSICAL LOCATION
            |--------------------------------------------------------------------------
            */

            $table->string('rack')->nullable();
            $table->string('rack_u')->nullable();


            /*
            |--------------------------------------------------------------------------
            | OPERATIONAL STATUS
            |--------------------------------------------------------------------------
            */

            $table->enum('operational_status', [
                'up',
                'degraded',
                'down',
            ])->nullable();


            /*
            |--------------------------------------------------------------------------
            | NOTES
            |--------------------------------------------------------------------------
            */

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servers');
    }
};
