<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Tests\TestCase;

class HelpersTest extends TestCase
{
    public function test_format_rupiah_memakai_titik_ribuan_tanpa_desimal(): void
    {
        $this->assertSame('Rp1.250.000', format_rupiah(1250000));
        $this->assertSame('Rp0', format_rupiah(0));
    }

    public function test_format_tanggal_memakai_nama_bulan_indonesia(): void
    {
        $this->assertSame('1 Des 2026', format_tanggal('2026-12-01'));
        $this->assertSame('9 Agu 2026', format_tanggal(CarbonImmutable::parse('2026-08-09')));
        $this->assertSame('', format_tanggal(null));
    }

    public function test_normalize_whatsapp_menyeragamkan_semua_format(): void
    {
        $this->assertSame('6281234567890', normalize_whatsapp('0812-3456-7890'));
        $this->assertSame('6281234567890', normalize_whatsapp('+62 812 3456 7890'));
        $this->assertSame('6281234567890', normalize_whatsapp('6281234567890'));
        $this->assertSame('6281234567890', normalize_whatsapp('81234567890'));
        $this->assertNull(normalize_whatsapp(''));
        $this->assertNull(normalize_whatsapp(null));
    }

    public function test_whatsapp_url_mengenkode_pesan(): void
    {
        $url = whatsapp_url('6281234567890', 'Halo, saya tertarik dengan Kamar 01. Apakah masih tersedia?');

        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $url);
        $this->assertStringContainsString('Kamar%2001', $url);
        $this->assertStringNotContainsString(' ', $url);
    }
}
