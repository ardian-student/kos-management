<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Kos;
use App\Models\Occupancy;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_tagihan_duplikat_untuk_periode_sama_ditolak_database(): void
    {
        $occupancy = $this->occupancy();

        Invoice::query()->create([
            'occupancy_id' => $occupancy->id,
            'periode' => '2026-12',
            'jumlah_tagihan' => 750000,
            'jatuh_tempo' => '2026-12-10',
            'status' => InvoiceStatus::BelumBayar,
        ]);

        $this->expectException(QueryException::class);

        Invoice::query()->create([
            'occupancy_id' => $occupancy->id,
            'periode' => '2026-12',
            'jumlah_tagihan' => 750000,
            'jatuh_tempo' => '2026-12-10',
            'status' => InvoiceStatus::BelumBayar,
        ]);
    }

    public function test_generator_tagihan_idempoten(): void
    {
        $occupancy = $this->occupancy();

        $this->artisan('invoices:generate', ['--periode' => '2026-12'])->assertSuccessful();
        $this->artisan('invoices:generate', ['--periode' => '2026-12'])->assertSuccessful();

        $this->assertSame(1, $occupancy->invoices()->where('periode', '2026-12')->count());
    }

    public function test_generator_memakai_harga_disepakati_lalu_harga_kamar(): void
    {
        $occupancy = $this->occupancy(['harga_disepakati' => 500000]);

        $this->artisan('invoices:generate', ['--periode' => '2026-12'])->assertSuccessful();

        $this->assertSame(500000, (int) $occupancy->invoices()->first()->jumlah_tagihan);

        $fallback = $this->occupancy();
        $this->artisan('invoices:generate', ['--periode' => '2026-12'])->assertSuccessful();

        $this->assertSame(750000, (int) $fallback->invoices()->first()->jumlah_tagihan);
    }

    public function test_periode_memakai_zona_waktu_jakarta_saat_tanggal_31_malam(): void
    {
        $this->occupancy();

        Carbon::setTestNow(Carbon::parse('2026-12-31 23:30:00', 'Asia/Jakarta'));

        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('2026-12', now()->format('Y-m'));

        $this->artisan('invoices:generate')->assertSuccessful();

        $this->assertDatabaseHas('invoices', ['periode' => '2026-12']);

        Carbon::setTestNow();
    }

    public function test_jatuh_tempo_mengikuti_tanggal_hunian_di_bulan_periode(): void
    {
        $occupancy = $this->occupancy(['tanggal_jatuh_tempo' => '2026-01-31']);

        $this->artisan('invoices:generate', ['--periode' => '2026-02'])->assertSuccessful();

        $this->assertDatabaseHas('invoices', [
            'occupancy_id' => $occupancy->id,
            'periode' => '2026-02',
            'jatuh_tempo' => '2026-02-28 00:00:00',
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function occupancy(array $attributes = []): Occupancy
    {
        $kos = Kos::factory()->create();

        return Occupancy::factory()->create(array_merge([
            'tenant_id' => Tenant::factory()->create()->id,
            'room_id' => Room::factory()->create([
                'kos_id' => $kos->id,
                'harga_bulanan' => 750000,
            ])->id,
            'aktif' => true,
        ], $attributes));
    }
}
