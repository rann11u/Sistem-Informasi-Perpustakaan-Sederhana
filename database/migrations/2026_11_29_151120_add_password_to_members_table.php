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
        Schema::table('members', function (Blueprint $table) {
            $table->string('password')->nullable()->after('email');
            $table->rememberToken()->after('password');
        });

        // Hapus role 'member' dari ENUM tabel users, kembalikan hanya 'admin' dan 'petugas'
        // Jika ada user dengan role member, hapus atau ubah
        DB::table('users')->where('role', 'member')->delete();
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'petugas') NOT NULL DEFAULT 'petugas'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'petugas', 'member') NOT NULL DEFAULT 'member'");

        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['password', 'remember_token']);
        });
    }
};
