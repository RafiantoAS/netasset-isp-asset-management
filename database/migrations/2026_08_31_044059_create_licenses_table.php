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
        Schema::create('licenses', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | ASSET RELATION
            |--------------------------------------------------------------------------
            */

            $table->foreignId('asset_id')
                ->nullable()
                ->constrained('assets')
                ->nullOnDelete();


            /*
            |--------------------------------------------------------------------------
            | LICENSE INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('license_code')->unique();

            $table->string('name');

            $table->text('description')->nullable();

            $table->string('type')->nullable();

            $table->string('vendor')->nullable();

            $table->string('product')->nullable();

            $table->string('license_id')->nullable()->unique();


            /*
            |--------------------------------------------------------------------------
            | ENTITLEMENT
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('seats')
                ->nullable();

            $table->unsignedInteger('used_seats')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | VALIDITY
            |--------------------------------------------------------------------------
            */

            $table->date('start_date')
                ->nullable();

            $table->date('expiry_date')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | LIFECYCLE
            |--------------------------------------------------------------------------
            |
            | Lifecycle describes the lifecycle stage of the license.
            |
            */

            $table->enum('lifecycle_status', [
                'provisioned',
                'active',
                'maintenance',
                'retired',
            ])->default('active');


            /*
            |--------------------------------------------------------------------------
            | OPERATIONAL STATUS
            |--------------------------------------------------------------------------
            |
            | Operational status describes the current operational condition.
            |
            */

            $table->enum('operational_status', [
                'active',
                'inactive',
                'expiring_soon',
                'expired',
            ])->default('active');


            /*
            |--------------------------------------------------------------------------
            | RELATIONSHIPS
            |--------------------------------------------------------------------------
            */

            $table->string('customer')->nullable();

            $table->string('provider')->nullable();

            $table->string('location')->nullable();

            $table->string('related_asset')->nullable();


            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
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
        Schema::dropIfExists('licenses');
    }
};
