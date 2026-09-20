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
    Schema::create('olts', function (Blueprint $table) {
        $table->id();

        $table->foreignId('asset_id')
            ->unique()
            ->constrained('assets')
            ->cascadeOnDelete();

        $table->string('hostname')->nullable();
        $table->string('vendor')->nullable();
        $table->string('model')->nullable();
        $table->string('part_number')->nullable();

        $table->ipAddress('management_ip')->nullable();
        $table->string('mac_address', 50)->nullable();

        $table->string('olt_type')->nullable();
        $table->string('pon_type')->nullable();

        $table->unsignedInteger('pon_port_count')->nullable();
        $table->unsignedInteger('uplink_port_count')->nullable();

        $table->string('software_version')->nullable();
        $table->string('firmware_version')->nullable();

        $table->string('rack', 100)->nullable();
        $table->string('rack_u', 50)->nullable();

        $table->enum('operational_status', [
            'up',
            'down',
            'maintenance',
        ])->nullable();

        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('olts');
    }
};
