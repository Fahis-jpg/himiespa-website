<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organization_profiles', function (Blueprint $table) {
            $table->id();
            $table->text('about_us')->nullable();        // Penjelasan Himpunan
            $table->text('vision')->nullable();          // Visi
            $table->json('mission')->nullable();         // Misi (dibuat JSON agar bisa list dinamis)
            $table->string('logo')->nullable();          // File Logo Himpunan
            $table->text('logo_philosophy')->nullable(); // Filosofi Logo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_profiles');
    }
};
