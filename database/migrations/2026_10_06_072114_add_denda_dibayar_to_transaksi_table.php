<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi', 'denda')) {
                $table->integer('denda')->default(0)->after('status');
            }
            if (!Schema::hasColumn('transaksi', 'denda_dibayar')) {
                $table->boolean('denda_dibayar')->default(false)->after('denda');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            if (Schema::hasColumn('transaksi', 'denda')) {
                $table->dropColumn('denda');
            }
            if (Schema::hasColumn('transaksi', 'denda_dibayar')) {
                $table->dropColumn('denda_dibayar');
            }
        });
    }
};