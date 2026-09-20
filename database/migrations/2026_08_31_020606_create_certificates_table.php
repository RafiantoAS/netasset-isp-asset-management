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
    Schema::create('certificates', function (Blueprint $table) {
        $table->id();

        $table->foreignId('asset_id')
            ->nullable()
            ->constrained('assets')
            ->nullOnDelete();

        $table->string('certificate_code')->unique();
        $table->string('name');
        $table->text('description')->nullable();

        $table->string('type');
        $table->string('issuer');
        $table->string('serial_number')->unique();

        $table->string('domain')->nullable();
        $table->text('san')->nullable();

        $table->date('valid_from')->nullable();
        $table->date('valid_until')->nullable();

        $table->enum('lifecycle_status', [
            'provisioned',
            'active',
            'maintenance',
            'retired',
        ])->default('active');

        $table->enum('operational_status', [
            'active',
            'inactive',
            'expiring_soon',
            'expired',
        ])->default('active');

        $table->string('customer')->nullable();
        $table->string('provider')->nullable();
        $table->string('location')->nullable();

        $table->string('related_asset')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
