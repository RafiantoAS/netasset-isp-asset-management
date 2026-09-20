<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('racks', function (Blueprint $table) {
            $table->id('rack_id');

            $table->foreignId('location_id')
    ->constrained('locations', 'id')
    ->cascadeOnUpdate()
    ->restrictOnDelete();

            $table->string('rack_name');
            $table->string('rack_type')->nullable();
            $table->string('row')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('racks');
    }
};