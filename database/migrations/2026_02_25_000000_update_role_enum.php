<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // update enum to include petugas
        if (Schema::hasColumn('users', 'role')) {
            // depending on DB driver we can use raw
            DB::statement("ALTER TABLE users MODIFY role ENUM('user','admin','petugas') NOT NULL DEFAULT 'user'");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE users MODIFY role ENUM('user','admin') NOT NULL DEFAULT 'user'");
        }
    }
};