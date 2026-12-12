<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transaksi') && Schema::hasColumn('transaksi', 'status')) {
            DB::statement("ALTER TABLE `transaksi` MODIFY COLUMN `status` ENUM('dipinjam', 'menunggu_konfirmasi', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('transaksi') && Schema::hasColumn('transaksi', 'status')) {
            DB::table('transaksi')
                ->where('status', 'menunggu_konfirmasi')
                ->update(['status' => 'dipinjam']);

            DB::statement("ALTER TABLE `transaksi` MODIFY COLUMN `status` ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
        }
    }
};