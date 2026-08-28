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
        Schema::create('notifications', function (Blueprint $table) {
            // ID menggunakan UUID (wajib untuk notifikasi Laravel)
            $table->uuid('id')->primary();
            
            // Jenis notifikasi (Nama Class Notification, misal: App\Notifications\OrderCreated)
            $table->string('type');
            
            // Relasi Polymorphic (Siapa yang menerima notifikasi)
            // Akan membuat kolom: notifiable_type (App\Models\User) dan notifiable_id (1)
            $table->morphs('notifiable');
            
            // Isi data notifikasi (JSON), misal: {"order_id": 1, "message": "Pesanan baru!"}
            $table->text('data');
            
            // Status baca (Null = Belum dibaca)
            $table->timestamp('read_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};