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
        Schema::create('locations', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Basic Location Information
            |--------------------------------------------------------------------------
            */

            $table->string('location_code')->unique();

            $table->string('name');

            $table->string('type');


            /*
            |--------------------------------------------------------------------------
            | Location Hierarchy
            |--------------------------------------------------------------------------
            |
            | A location can have another location as its parent.
            |
            | Example:
            |
            | Jakarta Data Center
            |      └── POP Jakarta
            |              └── Rack A
            |
            */

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete();


            /*
            |--------------------------------------------------------------------------
            | Location Details
            |--------------------------------------------------------------------------
            */

            $table->string('coordinates')->nullable();

            $table->text('address')->nullable();

            $table->string('status')->default('active');

            $table->text('description')->nullable();


            /*
            |--------------------------------------------------------------------------
            | Timestamps
            |--------------------------------------------------------------------------
            */

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
