<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE vms
            MODIFY COLUMN status
            ENUM('running', 'stopped', 'suspended', 'disabled')
            NOT NULL DEFAULT 'running'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE vms
            MODIFY COLUMN status
            ENUM('running', 'stopped', 'suspended')
            NOT NULL DEFAULT 'running'
        ");
    }
};
