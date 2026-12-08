<?php

namespace Tests\Feature;

use App\Enums\RoomStatus;
use App\Models\Kos;
use App\Models\Occupancy;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        Kos::factory()->create(['owner_id' => $this->owner->id]);
    }

    public function test_pemilik_bisa_menambah_kamar(): void
    {
        $this->actingAs($this->owner)
            ->post('/kamar', [
                'nama' => 'Kamar 01',
                'tipe' => 'Standar',
                'harga_bulanan' => 750000,
                'status' => 'tersedia',
                'tampil_publik' => '1',
            ])
            ->assertRedirect(route('kamar.index'));

        $this->assertDatabaseHas('rooms', [
            'nama' => 'Kamar 01',
            'harga_bulanan' => 750000,
            'status' => 'tersedia',
            'tampil_publik' => true,
        ]);
    }

    public function test_validasi_menolak_nama_kosong_dan_harga_nol(): void
    {
        $this->actingAs($this->owner)
            ->post('/kamar', [
                'nama' => '',
                'harga_bulanan' => 0,
                'status' => 'tersedia',
            ])
            ->assertSessionHasErrors(['nama', 'harga_bulanan']);
    }

    public function test_validasi_menolak_status_di_luar_enum(): void
    {
        $this->actingAs($this->owner)
            ->post('/kamar', [
                'nama' => 'Kamar 01',
                'harga_bulanan' => 750000,
                'status' => 'kosong',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_pemilik_bisa_mengubah_kamar(): void
    {
        $room = Room::factory()->create(['kos_id' => Kos::query()->first()->id]);

        $this->actingAs($this->owner)
            ->put('/kamar/'.$room->id, [
                'nama' => 'Kamar 02',
                'tipe' => 'Deluxe',
                'harga_bulanan' => 900000,
                'status' => 'perawatan',
                'tampil_publik' => '0',
            ])
            ->assertRedirect(route('kamar.index'));

        $room->refresh();

        $this->assertSame('Kamar 02', $room->nama);
        $this->assertSame(900000, $room->harga_bulanan);
        $this->assertSame(RoomStatus::Perawatan, $room->status);
        $this->assertFalse($room->tampil_publik);
    }

    public function test_kamar_dengan_hunian_aktif_tidak_bisa_dihapus(): void
    {
        $room = Room::factory()->create(['kos_id' => Kos::query()->first()->id]);
        Occupancy::factory()->create([
            'room_id' => $room->id,
            'tenant_id' => Tenant::factory()->create()->id,
            'aktif' => true,
        ]);

        $this->actingAs($this->owner)
            ->delete('/kamar/'.$room->id)
            ->assertSessionHas('warning');

        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }

    public function test_kamar_tanpa_hunian_bisa_dihapus(): void
    {
        $room = Room::factory()->create(['kos_id' => Kos::query()->first()->id]);

        $this->actingAs($this->owner)
            ->delete('/kamar/'.$room->id)
            ->assertRedirect(route('kamar.index'));

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_status_kamar_bisa_diubah(): void
    {
        $room = Room::factory()->create([
            'kos_id' => Kos::query()->first()->id,
            'status' => RoomStatus::Tersedia,
        ]);

        $this->actingAs($this->owner)
            ->patch('/kamar/'.$room->id.'/status', ['status' => 'perawatan'])
            ->assertSessionHas('status');

        $this->assertSame(RoomStatus::Perawatan, $room->fresh()->status);
    }

    public function test_kamar_terisi_tidak_bisa_diubah_menjadi_tersedia(): void
    {
        $room = Room::factory()->create([
            'kos_id' => Kos::query()->first()->id,
            'status' => RoomStatus::Terisi,
        ]);
        Occupancy::factory()->create([
            'room_id' => $room->id,
            'tenant_id' => Tenant::factory()->create()->id,
            'aktif' => true,
        ]);

        $this->actingAs($this->owner)
            ->patch('/kamar/'.$room->id.'/status', ['status' => 'tersedia'])
            ->assertSessionHas('warning');

        $this->assertSame(RoomStatus::Terisi, $room->fresh()->status);
    }
}
