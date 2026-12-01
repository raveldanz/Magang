<?php

namespace Tests\Unit;

use App\Services\Documents\TemplateRenderer;
use Tests\TestCase;

class TemplateRendererTest extends TestCase
{
    public function test_isian_diganti_dan_teks_di_escape(): void
    {
        $html = TemplateRenderer::render('<b>{nama}</b>', ['nama' => '<x>']);

        $this->assertSame('&lt;b&gt;&lt;x&gt;&lt;/b&gt;', $html->toHtml());
    }

    public function test_tanda_bintang_ganda_menjadi_strong(): void
    {
        $html = TemplateRenderer::render('Halo **{nama}**, selamat datang', ['nama' => 'Budi']);

        $this->assertSame('Halo <strong>Budi</strong>, selamat datang', $html->toHtml());
    }

    public function test_isian_tak_dikenal_dilaporkan(): void
    {
        $unknown = TemplateRenderer::unknownPlaceholders('Halo {nama}, dari {instansi} dan {asing}', ['nama', 'instansi']);

        $this->assertSame(['asing'], $unknown);
    }

    public function test_tidak_ada_isian_tak_dikenal_bila_semua_terdaftar(): void
    {
        $unknown = TemplateRenderer::unknownPlaceholders('Halo {nama}', ['nama']);

        $this->assertSame([], $unknown);
    }

    public function test_lines_mengembalikan_satu_html_per_baris(): void
    {
        $lines = TemplateRenderer::lines("Baris satu {nama}\nBaris dua", ['nama' => 'Siti']);

        $this->assertCount(2, $lines);
        $this->assertSame('Baris satu Siti', $lines[0]->toHtml());
        $this->assertSame('Baris dua', $lines[1]->toHtml());
    }
}
