<?php

namespace Tests\Feature\Settings;

use App\Settings\SettingRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class SettingRegistryTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_kunci_unik_dan_bawaan_lolos_aturannya_sendiri(): void
    {
        $registry = new SettingRegistry;
        $definitions = $registry->definitions();

        $keys = array_keys($definitions);
        $this->assertSame(count($keys), count(array_unique($keys)));

        foreach ($definitions as $key => $definition) {
            $this->assertSame($key, $definition->key);

            $validator = Validator::make(['v' => $definition->default], ['v' => $definition->rules]);
            $this->assertTrue(
                $validator->passes(),
                sprintf('Nilai bawaan butir "%s" tidak lolos aturannya sendiri: %s', $key, json_encode($validator->errors()->all()))
            );
        }
    }

    public function test_setiap_butir_menunjuk_kategori_dan_bagian_yang_ada(): void
    {
        $registry = new SettingRegistry;
        $categories = $registry->categories();

        $sectionsByCategory = [];
        foreach ($categories as $category) {
            $sectionsByCategory[$category['slug']] = array_keys($category['sections']);
        }

        foreach ($registry->definitions() as $key => $definition) {
            $this->assertArrayHasKey(
                $definition->category,
                $sectionsByCategory,
                sprintf('Butir "%s" menunjuk kategori yang tidak ada: %s', $key, $definition->category)
            );

            $this->assertContains(
                $definition->section,
                $sectionsByCategory[$definition->category],
                sprintf('Butir "%s" menunjuk bagian yang tidak ada: %s', $key, $definition->section)
            );
        }
    }

    public function test_label_kategori_dan_bagian_tidak_memakai_ampersand(): void
    {
        $registry = new SettingRegistry;

        foreach ($registry->categories() as $category) {
            $this->assertStringNotContainsString('&', $category['label']);
            foreach ($category['sections'] as $sectionLabel) {
                $this->assertStringNotContainsString('&', $sectionLabel);
            }
        }

        foreach ($registry->definitions() as $definition) {
            $this->assertStringNotContainsString('&', $definition->label);
            $this->assertStringNotContainsString('&', $definition->help);
        }
    }

    public function test_kunci_tak_dikenal_melempar_pengecualian(): void
    {
        $registry = new SettingRegistry;

        $this->assertFalse($registry->has('kunci.tidak.dikenal'));

        $this->expectException(\InvalidArgumentException::class);
        $registry->get('kunci.tidak.dikenal');
    }

    public function test_migrasi_membuat_dua_tabel(): void
    {
        $this->assertTrue(Schema::hasTable('system_settings'));
        $this->assertTrue(Schema::hasTable('system_setting_revisions'));
    }
}
