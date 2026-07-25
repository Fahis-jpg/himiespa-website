<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ambil ID pertama dari tabel executives sebagai default aman
        $firstExecutiveId = DB::table('executives')->value('id');

        if ($firstExecutiveId) {
            // Update semua posts lama agar menggunakan ID executive yang valid
            DB::table('posts')->update(['user_id' => $firstExecutiveId]);
        } else {
            // Jika belum ada data di executives sama sekali, kosongkan tabel posts sementara
            DB::table('posts')->truncate();
        }

        // 2. Lepas foreign key lama HANYA jika masih ada di database (mencegah error 1091)
        try {
            Schema::table('posts', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        } catch (\Exception $e) {
            // Abaikan jika foreign key sudah pernah terhapus sebelumnya
        }

        // 3. Tambahkan foreign key baru yang mengarah ke tabel executives
        Schema::table('posts', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('executives')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        try {
            Schema::table('posts', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        } catch (\Exception $e) {
            // Abaikan error saat rollback
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }
};
