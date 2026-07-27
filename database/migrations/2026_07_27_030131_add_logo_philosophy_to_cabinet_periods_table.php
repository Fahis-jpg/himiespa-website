<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cabinet_periods', function (Blueprint $table) {
            // Tambahkan kolom logo_philosophy bertipe text dan boleh kosong (nullable)
            $table->text('logo_philosophy')->nullable()->after('logo');
        });
    }

    public function down(): void
    {
        Schema::table('cabinet_periods', function (Blueprint $table) {
            $table->dropColumn('logo_philosophy');
        });
    }
};
