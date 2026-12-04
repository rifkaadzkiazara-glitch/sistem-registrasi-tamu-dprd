<?php

namespace Tests\Feature;

use App\Support\RegistrasiQrCode;
use Tests\TestCase;

class HomeQrCodeTest extends TestCase
{
    public function test_home_page_renders_locally_generated_qr_code_for_registrasi()
    {
        $expectedUrl = route('registrasi');
        $expectedDataUri = RegistrasiQrCode::dataUri($expectedUrl);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertDontSee('api.qrserver.com', false)
            ->assertSee($expectedDataUri, false)
            ->assertSee('data-qr-url="' . $expectedUrl . '"', false)
            ->assertSee('href="' . $expectedUrl . '"', false);

        $decodedSvg = base64_decode(str_replace('data:image/svg+xml;base64,', '', $expectedDataUri), true);
        $this->assertNotFalse($decodedSvg);
        $this->assertStringContainsString('<svg', $decodedSvg);
        $this->assertStringContainsString('</svg>', $decodedSvg);
    }

    public function test_qrcode_endpoint_returns_valid_svg_for_registrasi()
    {
        $expectedSvg = RegistrasiQrCode::svg(route('registrasi'));

        $response = $this->get(route('registrasi.qrcode'));

        $response->assertOk();
        $this->assertStringContainsString('image/svg+xml', $response->headers->get('content-type'));
        $this->assertSame($expectedSvg, $response->getContent());
    }
}
