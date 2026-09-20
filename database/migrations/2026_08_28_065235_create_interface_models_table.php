<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interfaces', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_id')
                ->nullable()
                ->constrained('assets')
                ->nullOnDelete();

            $table->string('name');
            $table->string('type')->nullable();
            $table->string('mac_address', 17)->nullable();
            $table->unsignedInteger('mtu')->default(1500);

            $table->enum('status', [
                'up',
                'down',
                'disabled',
            ])->default('down');

            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interfaces');
    }
};
