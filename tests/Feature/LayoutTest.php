<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    public function test_all_admin_pages_share_the_same_navigation_and_mark_the_current_page()
    {
        $pages = [
            'admin.dashboard' => ['admin.dashboard', [
                'totalTamu' => 0, 'totalTamuHariIni' => 0,
                'kunjunganTerdaftar' => 0, 'kunjunganTerlaksana' => 0,
                'kunjunganTerbaru' => collect(),
            ]],
            'admin.tamu' => ['admin.tamu.index', ['tamus' => collect(), 'search' => '']],
            'admin.kunjungan' => ['admin.kunjungan', ['kunjungans' => collect()]],
            'admin.dokumentasi' => ['admin.dokumentasi', [
                'kunjungans' => collect(), 'dokumentasis' => collect(),
            ]],
            'admin.rekap' => ['admin.rekap', ['kunjungans' => collect()]],
        ];
        $expectedLinks = array_merge(array_keys($pages), ['registrasi', 'admin.logout']);
        $navigation = null;

        foreach ($pages as $routeName => [$view, $data]) {
            $this->app['request']->setRouteResolver(function () use ($routeName) {
                return Route::getRoutes()->getByName($routeName)->bind($this->app['request']);
            });
            $html = view($view, $data)->render();
            $dom = new \DOMDocument();
            @$dom->loadHTML($html);
            $xpath = new \DOMXPath($dom);
            $links = $xpath->query('//aside//nav//a');
            $this->assertCount(count($expectedLinks), $links, $view);
            foreach ($links as $index => $link) {
                $this->assertSame(route($expectedLinks[$index]), $link->getAttribute('href'));
            }
            $activeLinks = $xpath->query('//aside//a[@aria-current="page"]');
            $this->assertCount(1, $activeLinks, $view);
            $this->assertSame(route($routeName), $activeLinks->item(0)->getAttribute('href'));
            $this->assertStringContainsString('css/admin.css', $html);
            $this->assertSame(1, $xpath->query('//main//h1')->length);

            // Only the current-page attributes may differ across sidebar renders.
            $sidebar = $dom->saveHTML($xpath->query('//aside')->item(0));
            $sidebar = str_replace([' active', ' aria-current="page"'], '', $sidebar);
            if ($navigation !== null) {
                $this->assertSame($navigation, $sidebar);
            }
            $navigation = $sidebar;
        }
    }

    public function test_public_pages_render_with_shared_brand_and_stylesheets()
    {
        foreach (['/', '/registrasi', '/admin/login'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('css/app-ui.css', false)
                ->assertSee('Logo DPRD Kota Bogor');
        }

        $kunjungan = (object) [
            'id' => 1, 'tanggal' => '2026-12-04', 'tujuan' => 'Sekretariat',
            'status' => 'Terdaftar',
            'tamu' => (object) ['nama' => 'Tamu Contoh', 'instansi' => 'Instansi Contoh'],
        ];
        $this->assertStringContainsString('REG-20261204-0001', view('registrasi-berhasil', compact('kunjungan'))->render());
    }
}
