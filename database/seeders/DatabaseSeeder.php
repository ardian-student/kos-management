<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Enums\RoomStatus;
use App\Enums\TenantStatus;
use App\Models\Invoice;
use App\Models\Kos;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Data dev untuk mencoba setiap layar. Jangan dipakai di produksi.
     */
    public function run(): void
    {
        $owner = User::factory()->create([
            'name' => 'Pemilik Kos',
            'email' => 'test@example.com',
        ]);

        $kos = Kos::query()->create([
            'owner_id' => $owner->id,
            'nama' => 'Kos Melati',
            'alamat' => 'Jl. Melati No. 12, Sleman, Yogyakarta',
            'deskripsi' => 'Kos putri dekat kampus, lingkungan tenang, dan akses jalan lebar untuk motor maupun mobil.',
            'whatsapp_number' => '6281234567890',
            'aturan_kos' => "Jam tamu sampai pukul 22.00.\nDilarang membawa hewan peliharaan.\nParkir motor di area yang disediakan.",
            'peta_url' => null,
        ]);

        $facilitySets = [
            ['AC', 'Kamar mandi dalam', 'WiFi', 'Lemari'],
            ['AC', 'Kamar mandi luar', 'WiFi', 'Meja belajar'],
            ['Kipas angin', 'Kamar mandi dalam', 'WiFi', 'Lemari'],
        ];

        $rooms = collect(range(1, 12))->map(function (int $number) use ($kos, $facilitySets) {
            $room = Room::query()->create([
                'kos_id' => $kos->id,
                'nama' => 'Kamar '.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'tipe' => $number % 3 === 0 ? 'Deluxe' : ($number % 2 === 0 ? 'Balkon' : 'Standar'),
                'harga_bulanan' => $number % 3 === 0 ? 1250000 : ($number % 2 === 0 ? 900000 : 750000),
                'deskripsi' => 'Kamar '.$number.' dengan jendela menghadap halaman belakang. Sudah termasuk listrik dan air.',
                'status' => RoomStatus::Tersedia,
                'tampil_publik' => $number !== 12,
            ]);

            foreach ($facilitySets[$number % 3] as $facility) {
                $room->facilities()->create(['nama_fasilitas' => $facility]);
            }

            return $room;
        });

        $tenants = [
            ['nama' => 'Anisa Rahmawati', 'no_whatsapp' => '6281111111111', 'pekerjaan' => 'Mahasiswa', 'alamat_asal' => 'Klaten'],
            ['nama' => 'Bagas Prakoso', 'no_whatsapp' => '6282222222222', 'pekerjaan' => 'Karyawan swasta', 'alamat_asal' => 'Solo'],
            ['nama' => 'Citra Lestari', 'no_whatsapp' => '6283333333333', 'pekerjaan' => 'Guru', 'alamat_asal' => 'Magelang'],
        ];

        $thisMonth = Carbon::now()->startOfMonth();

        foreach ($tenants as $index => $data) {
            $room = $rooms[$index];
            $room->update(['status' => RoomStatus::Terisi]);

            $tenant = Tenant::query()->create($data + ['status' => TenantStatus::Aktif]);

            $occupancy = $tenant->occupancies()->create([
                'room_id' => $room->id,
                'tanggal_masuk' => $thisMonth->copy()->subMonths(3)->toDateString(),
                'tanggal_jatuh_tempo' => $thisMonth->copy()->addDays(9)->toDateString(),
                'harga_disepakati' => $room->harga_bulanan,
                'aktif' => true,
            ]);

            $lastMonthInvoice = Invoice::query()->create([
                'occupancy_id' => $occupancy->id,
                'periode' => $thisMonth->copy()->subMonth()->format('Y-m'),
                'jumlah_tagihan' => $room->harga_bulanan,
                'jatuh_tempo' => $thisMonth->copy()->subMonth()->addDays(9)->toDateString(),
                'status' => InvoiceStatus::Lunas,
            ]);

            Payment::query()->create([
                'invoice_id' => $lastMonthInvoice->id,
                'jumlah' => $room->harga_bulanan,
                'tanggal_bayar' => $thisMonth->copy()->subMonth()->addDays(5)->toDateString(),
                'metode' => $index === 0 ? PaymentMethod::Transfer : PaymentMethod::Tunai,
                'catatan' => null,
                'bukti_url' => null,
            ]);

            $currentInvoice = Invoice::query()->create([
                'occupancy_id' => $occupancy->id,
                'periode' => $thisMonth->format('Y-m'),
                'jumlah_tagihan' => $room->harga_bulanan,
                'jatuh_tempo' => $thisMonth->copy()->addDays(9)->toDateString(),
                'status' => match ($index) {
                    0 => InvoiceStatus::Lunas,
                    1 => InvoiceStatus::Sebagian,
                    default => InvoiceStatus::BelumBayar,
                },
            ]);

            if ($index === 0) {
                Payment::query()->create([
                    'invoice_id' => $currentInvoice->id,
                    'jumlah' => $room->harga_bulanan,
                    'tanggal_bayar' => $thisMonth->copy()->addDays(3)->toDateString(),
                    'metode' => PaymentMethod::Transfer,
                    'catatan' => null,
                    'bukti_url' => null,
                ]);
            }

            if ($index === 1) {
                Payment::query()->create([
                    'invoice_id' => $currentInvoice->id,
                    'jumlah' => (int) round($room->harga_bulanan / 2),
                    'tanggal_bayar' => $thisMonth->copy()->addDays(4)->toDateString(),
                    'metode' => PaymentMethod::Tunai,
                    'catatan' => 'Dibayar sebagian, sisanya menyusul.',
                    'bukti_url' => null,
                ]);
            }
        }
    }
}
