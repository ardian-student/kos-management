<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Enums\RoomStatus;
use App\Models\Invoice;
use App\Models\Kos;
use App\Models\Occupancy;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomPhoto;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_hanya_kamar_tampil_publik_yang_muncul_di_katalog(): void
    {
        $kos = Kos::factory()->create(['whatsapp_number' => '6281234567890']);
        Room::factory()->create([
            'kos_id' => $kos->id,
            'nama' => 'Kamar Tampil',
            'tampil_publik' => true,
        ]);
        Room::factory()->create([
            'kos_id' => $kos->id,
            'nama' => 'Kamar Tersembunyi',
            'tampil_publik' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kamar Tampil')
            ->assertDontSee('Kamar Tersembunyi');
    }

    public function test_kamar_tersembunyi_mengembalikan_404(): void
    {
        $room = Room::factory()->create(['tampil_publik' => false]);

        $this->get('/kamar/'.$room->id)->assertNotFound();
    }

    public function test_tombol_whatsapp_memakai_pesan_berisi_nama_kamar(): void
    {
        $kos = Kos::factory()->create(['whatsapp_number' => '6281234567890']);
        $room = Room::factory()->create([
            'kos_id' => $kos->id,
            'nama' => 'Kamar 01',
            'status' => RoomStatus::Tersedia,
        ]);

        $response = $this->get('/kamar/'.$room->id);

        $response->assertOk();
        $response->assertSee('https://wa.me/6281234567890?text=', false);
        $response->assertSee(rawurlencode('Halo, saya tertarik dengan Kamar 01. Apakah masih tersedia?'), false);
        $response->assertSee('Pesan via WhatsApp');
    }

    public function test_kamar_terisi_menampilkan_tombol_nonaktif_berlabel(): void
    {
        $kos = Kos::factory()->create(['whatsapp_number' => '6281234567890']);
        $room = Room::factory()->create([
            'kos_id' => $kos->id,
            'nama' => 'Kamar 02',
            'status' => RoomStatus::Terisi,
        ]);

        $this
            ->get('/kamar/'.$room->id)
            ->assertOk()
            ->assertSee('Kamar sedang terisi')
            ->assertDontSee('wa.me', false);
    }

    public function test_tombol_whatsapp_tidak_dirender_tanpa_nomor_pemilik(): void
    {
        $kos = Kos::factory()->create(['whatsapp_number' => null]);
        Room::factory()->create(['kos_id' => $kos->id]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Pemesanan lewat WhatsApp belum tersedia.')
            ->assertDontSee('wa.me', false);
    }

    public function test_katalog_kosong_menjelaskan_alasan_dan_langkah_berikutnya(): void
    {
        Kos::factory()->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada kamar di katalog.')
            ->assertSee('Coba buka halaman ini lagi nanti.');
    }

    public function test_html_publik_tidak_memuat_data_penghuni_atau_pembayaran(): void
    {
        $kos = Kos::factory()->create([
            'nama' => 'Kos Melati',
            'whatsapp_number' => '6281234567890',
        ]);

        $room = Room::factory()->create([
            'kos_id' => $kos->id,
            'nama' => 'Kamar 03',
            'harga_bulanan' => 750000,
            'status' => RoomStatus::Terisi,
        ]);

        $tenant = Tenant::factory()->create([
            'nama' => 'Nama Rahasia Penghuni',
            'no_whatsapp' => '628999888777',
        ]);

        $occupancy = Occupancy::factory()->create([
            'tenant_id' => $tenant->id,
            'room_id' => $room->id,
            'aktif' => true,
        ]);

        $invoice = Invoice::query()->create([
            'occupancy_id' => $occupancy->id,
            'periode' => '2026-12',
            'jumlah_tagihan' => 987654,
            'jatuh_tempo' => '2026-12-10',
            'status' => InvoiceStatus::BelumBayar,
        ]);

        Payment::query()->create([
            'invoice_id' => $invoice->id,
            'jumlah' => 123456,
            'tanggal_bayar' => '2026-12-05',
            'metode' => 'tunai',
        ]);

        foreach (['/', '/kamar/'.$room->id] as $url) {
            $response = $this->get($url);

            $response->assertOk();
            $response->assertDontSee('Nama Rahasia Penghuni');
            $response->assertDontSee('628999888777');
            $response->assertDontSee('987654', false);
            $response->assertDontSee('123456', false);
        }
    }

    public function test_foto_katalog_lazy_dan_foto_utama_detail_prioritas_tinggi(): void
    {
        $kos = Kos::factory()->create();
        $room = Room::factory()->create(['kos_id' => $kos->id]);
        RoomPhoto::factory()->create([
            'room_id' => $room->id,
            'path' => 'rooms/contoh.webp',
            'alt' => 'Foto kamar contoh',
        ]);

        $this->get('/')->assertSee('loading="lazy"', false);
        $this->get('/kamar/'.$room->id)->assertSee('fetchpriority="high"', false);
    }
}
