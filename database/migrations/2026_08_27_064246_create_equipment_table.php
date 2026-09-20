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
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | CORE ASSET
            |--------------------------------------------------------------------------
            */

            $table->foreignId('asset_id')
                ->constrained('assets')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | EQUIPMENT INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('hostname')->nullable();
            $table->string('vendor')->nullable();
            $table->string('model')->nullable();
            $table->string('part_number')->nullable();

            $table->string('management_ip')->nullable();
            $table->string('mac_address', 50)->nullable();

            $table->string('equipment_type')->nullable();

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

            $table->string('operational_status')->nullable();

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
        Schema::dropIfExists('equipments');
    }
};
