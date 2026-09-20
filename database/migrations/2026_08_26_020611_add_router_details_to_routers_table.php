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
        Schema::table('routers', function (Blueprint $table) {
            $table->string('hostname', 255)
                ->nullable()
                ->after('asset_id');

            $table->string('vendor', 255)
                ->nullable()
                ->after('hostname');

            $table->string('model', 255)
                ->nullable()
                ->after('vendor');

            $table->string('part_number', 255)
                ->nullable()
                ->after('model');

            $table->string('management_ip', 45)
                ->nullable()
                ->after('part_number');

            $table->string('mac_address', 17)
                ->nullable()
                ->after('management_ip');

            $table->string('rack', 100)
                ->nullable()
                ->after('mac_address');

            $table->string('rack_u', 50)
                ->nullable()
                ->after('rack');

            $table->string('operational_status', 50)
                ->default('up')
                ->after('router_role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('routers', function (Blueprint $table) {
            $table->dropColumn([
                'hostname',
                'vendor',
                'model',
                'part_number',
                'management_ip',
                'mac_address',
                'rack',
                'rack_u',
                'operational_status',
            ]);
        });
    }
};
