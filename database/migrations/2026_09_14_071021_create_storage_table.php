<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('storage', function (Blueprint $table) {
            $table->id('storage_id');

            $table->foreignId('asset_id')
                ->constrained('assets', 'id')
                ->cascadeOnDelete();

            $table->string('storage_type', 50);

            $table->decimal('capacity_gb', 12, 2);

            $table->decimal('used_gb', 12, 2)
                ->default(0);

            $table->string('raid_type', 50)
                ->nullable();

            $table->text('description')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storage');
    }
};
