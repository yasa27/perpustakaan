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
        // add new enum values for status: pending (awaiting approval), pending_kembali (awaiting return confirmation), and ditolak
        // this uses raw SQL since Laravel doesn't support enum change easily
        if (Schema::hasTable('pinjamen')) {
            // using raw DB statement to alter enum
            \DB::statement("ALTER TABLE `pinjamen` MODIFY `status` enum('pending','dipinjam','pending_kembali','dikembalikan','ditolak') NOT NULL DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('pinjamen')) {
            // revert back to original enum without pending/ditolak
            \DB::statement("ALTER TABLE `pinjamen` MODIFY `status` enum('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam'");
        }
    }
};
