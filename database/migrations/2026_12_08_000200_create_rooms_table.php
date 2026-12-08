<?php

use App\Enums\RoomStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kos_id')->constrained('kos')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('nama');
            $table->string('tipe')->nullable();
            $table->unsignedBigInteger('harga_bulanan');
            $table->text('deskripsi')->nullable();
            $table->string('status', 20)->default(RoomStatus::Tersedia->value);
            $table->boolean('tampil_publik')->default(true);
            $table->timestamps();

            $table->unique(['kos_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
