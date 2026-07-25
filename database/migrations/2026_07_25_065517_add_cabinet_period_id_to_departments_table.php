<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            // Menambahkan kolom foreign key ke tabel cabinet_periods
            $table->foreignId('cabinet_period_id')
                ->after('id')
                ->constrained('cabinet_periods')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['cabinet_period_id']);
            $table->dropColumn('cabinet_period_id');
        });
    }
};
