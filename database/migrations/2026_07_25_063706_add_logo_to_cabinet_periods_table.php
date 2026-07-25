<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cabinet_periods', function (Blueprint $table) {
            // Menambahkan kolom logo (nullable agar aman jika tidak ada logo)
            $table->string('logo')->nullable()->after('year');
        });
    }

    public function down(): void
    {
        Schema::table('cabinet_periods', function (Blueprint $table) {
            $table->dropColumn('logo');
        });
    }
};
