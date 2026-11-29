<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: FotoKita Studio Ponorogo
            $table->string('city'); // Ponorogo / Jember
            $table->enum('type', ['permanent', 'popup'])->default('permanent');
            $table->text('address');
            $table->string('open_time', 40)->nullable(); // Contoh: 10.00 WIB
            $table->string('close_time', 40)->nullable(); // Contoh: 21.00 WIB
            $table->string('open_days', 100)->nullable(); // Contoh: Senin – Minggu
            $table->string('closed_days', 120)->nullable(); // Contoh: Tidak ada (Tutup Hari Raya) / Senin
            $table->string('operating_hours')->nullable(); // Contoh: Setiap Hari, 10.00 – 21.00 WIB
            $table->string('whatsapp_number', 30)->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
