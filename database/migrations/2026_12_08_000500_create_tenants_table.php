<?php

use App\Enums\TenantStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_whatsapp', 20);
            $table->string('pekerjaan')->nullable();
            $table->text('alamat_asal')->nullable();
            $table->string('kontak_darurat')->nullable();
            $table->string('status', 20)->default(TenantStatus::Aktif->value);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
