<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * We'll add a `status` enum so that books created by petugas can be
     * marked `pending` until an admin approves them. Admin-created books
     * should default to `approved`.
     *
     * Existing records are set to `approved` so nothing breaks.
     *
     * When the status is pending we hide the book from the public listing
     * until approved (handled in the controller query).
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved'])
                  ->default('approved')
                  ->after('jumlah_tersedia');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};