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
        Schema::create('asset_relationships', function (Blueprint $table) {
            $table->id();

            // =========================
            // ASSET RELATIONSHIP
            // =========================

            $table->foreignId('source_asset_id')
                ->constrained('assets')
                ->cascadeOnDelete();

            $table->foreignId('target_asset_id')
                ->constrained('assets')
                ->cascadeOnDelete();

            // =========================
            // RELATIONSHIP INFORMATION
            // =========================

            $table->string('relationship_type', 50);

            $table->text('description')->nullable();

            $table->timestamps();

            // Prevent duplicate relationship records
            $table->unique([
                'source_asset_id',
                'target_asset_id',
                'relationship_type',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_relationships');
    }
};
