
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_type_fields', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_type_id')
                ->constrained('asset_types')
                ->cascadeOnDelete();

            $table->string('field_key', 100);
            $table->string('field_label', 150);
            $table->string('field_type', 50)->default('text');

            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);

            $table->json('options')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(
                ['asset_type_id', 'field_key'],
                'asset_type_fields_type_key_unique'
            );

            $table->index(['asset_type_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_type_fields');
    }
};
