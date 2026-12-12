<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transaksi') || !Schema::hasColumn('transaksi', 'status')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `transaksi` MODIFY COLUMN `status` ENUM('menunggu_persetujuan', 'ditolak', 'dipinjam', 'menunggu_konfirmasi', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
        } else {
            Schema::table('transaksi', function (Blueprint $table) {
                $table->string('status')->default('dipinjam')->change();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('transaksi') || !Schema::hasColumn('transaksi', 'status')) {
            return;
        }

        // Pengajuan yang belum/tidak disetujui tidak pernah menjadi peminjaman, jadi dihapus saat rollback.
        DB::table('transaksi')->whereIn('status', ['menunggu_persetujuan', 'ditolak'])->delete();

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `transaksi` MODIFY COLUMN `status` ENUM('dipinjam', 'menunggu_konfirmasi', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
        }
    }
};
