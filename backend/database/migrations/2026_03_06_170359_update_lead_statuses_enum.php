<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Expand the ENUM to include both old and new statuses to allow data transition
        DB::statement("ALTER TABLE leads MODIFY COLUMN status ENUM('new', 'contacted', 'qualified', 'proposal', 'won', 'lost', 'pending', 'rejected', 'approved', 'on process') NOT NULL DEFAULT 'new'");

        // 2. Map existing data to new statuses using raw SQL to ensure ENUM compatibility
        DB::statement("UPDATE leads SET status = 'pending' WHERE status = 'new'");
        DB::statement("UPDATE leads SET status = 'on process' WHERE status IN ('contacted', 'qualified', 'proposal')");
        DB::statement("UPDATE leads SET status = 'approved' WHERE status = 'won'");
        DB::statement("UPDATE leads SET status = 'rejected' WHERE status = 'lost'");

        // 3. Restrict the ENUM to only the new statuses
        DB::statement("ALTER TABLE leads MODIFY COLUMN status ENUM('pending', 'rejected', 'approved', 'on process') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        // 1. Expand ENUM to allow reverse transition
        DB::statement("ALTER TABLE leads MODIFY COLUMN status ENUM('pending', 'rejected', 'approved', 'on process', 'new', 'contacted', 'qualified', 'proposal', 'won', 'lost') NOT NULL DEFAULT 'pending'");

        // 2. Reverse mapping
        DB::table('leads')->where('status', 'pending')->update(['status' => 'new']);
        DB::table('leads')->where('status', 'on process')->update(['status' => 'contacted']);
        DB::table('leads')->where('status', 'approved')->update(['status' => 'won']);
        DB::table('leads')->where('status', 'rejected')->update(['status' => 'lost']);

        // 3. Restrict ENUM to original values
        DB::statement("ALTER TABLE leads MODIFY COLUMN status ENUM('new', 'contacted', 'qualified', 'proposal', 'won', 'lost') NOT NULL DEFAULT 'new'");
    }
};
