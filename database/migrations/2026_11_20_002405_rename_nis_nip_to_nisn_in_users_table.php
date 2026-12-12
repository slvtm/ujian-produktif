<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'nis_nip') && !Schema::hasColumn('users', 'nisn')) {
                $table->renameColumn('nis_nip', 'nisn');
            } elseif (!Schema::hasColumn('users', 'nisn')) {
                $table->string('nisn', 50)->nullable()->after('username');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'nisn') && !Schema::hasColumn('users', 'nis_nip')) {
                $table->renameColumn('nisn', 'nis_nip');
            }
        });
    }
};