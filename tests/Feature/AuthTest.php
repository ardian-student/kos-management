<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/kamar')->assertRedirect('/login');
        $this->get('/pengaturan')->assertRedirect('/login');
    }

    public function test_pemilik_bisa_login(): void
    {
        $user = User::factory()->create([
            'email' => 'pemilik@example.com',
            'password' => 'rahasia123',
        ]);

        $response = $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_kata_sandi_salah_menampilkan_pesan(): void
    {
        User::factory()->create([
            'email' => 'pemilik@example.com',
            'password' => 'rahasia123',
        ]);

        $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_lima_percobaan_gagal_memicu_pembatasan(): void
    {
        User::factory()->create(['email' => 'pemilik@example.com']);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => 'pemilik@example.com',
                'password' => 'salah',
            ]);
        }

        $response = $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak', session('errors')->first('email'));
    }

    public function test_logout_menghapus_sesi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
