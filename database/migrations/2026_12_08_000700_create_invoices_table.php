<?php

use App\Enums\InvoiceStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('occupancy_id')->constrained('occupancies')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('periode', 7);
            $table->unsignedBigInteger('jumlah_tagihan');
            $table->date('jatuh_tempo');
            $table->string('status', 20)->default(InvoiceStatus::BelumBayar->value);
            $table->timestamps();

            $table->unique(['occupancy_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
