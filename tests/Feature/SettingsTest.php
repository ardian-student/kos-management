<?php

namespace Tests\Feature;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_pengaturan_membuat_satu_baris_kos(): void
    {
        $owner = User::factory()->create();

        $this->actingAs($owner)->get('/pengaturan')->assertOk();

        $this->assertSame(1, Kos::query()->count());
        $this->assertSame($owner->id, Kos::query()->first()->owner_id);
    }

    public function test_nomor_whatsapp_disimpan_ternormalisasi(): void
    {
        $owner = User::factory()->create();
        Kos::factory()->create(['owner_id' => $owner->id]);

        $this->actingAs($owner)
            ->put('/pengaturan', [
                'nama' => 'Kos Melati',
                'alamat' => 'Jl. Melati No. 12',
                'whatsapp_number' => '+62 812-3456-7890',
            ])
            ->assertRedirect(route('pengaturan.edit'));

        $this->assertSame('6281234567890', Kos::query()->first()->whatsapp_number);
    }

    public function test_nomor_tidak_valid_ditolak(): void
    {
        $owner = User::factory()->create();
        Kos::factory()->create(['owner_id' => $owner->id]);

        $this->actingAs($owner)
            ->put('/pengaturan', [
                'nama' => 'Kos Melati',
                'whatsapp_number' => 'bukan nomor',
            ])
            ->assertSessionHasErrors('whatsapp_number');
    }

    public function test_nama_kos_wajib_diisi(): void
    {
        $owner = User::factory()->create();
        Kos::factory()->create(['owner_id' => $owner->id]);

        $this->actingAs($owner)
            ->put('/pengaturan', ['nama' => ''])
            ->assertSessionHasErrors('nama');
    }
}
