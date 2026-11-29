<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            // true = member sudah mengajukan permohonan perpanjangan, menunggu approval admin/petugas
            $table->boolean('extension_requested')->default(false)->after('is_extended');
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropColumn('extension_requested');
        });
    }
};
