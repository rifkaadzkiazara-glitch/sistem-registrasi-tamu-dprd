<?php

namespace App\Support;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;

class RegistrasiQrCode
{
    public static function targetUrl(Request $request): string
    {
        $host = $request->getHost();
        $lanIp = trim((string) env('LAN_IP', ''));

        if (in_array($host, ['localhost', '127.0.0.1'], true) && $lanIp !== '') {
            $scheme = $request->getScheme();
            $port = $request->getPort();
            $isDefaultPort = ($scheme === 'http' && $port === 80)
                || ($scheme === 'https' && $port === 443);

            return $scheme . '://' . $lanIp . ($port && !$isDefaultPort ? ':' . $port : '') . '/registrasi';
        }

        return route('registrasi');
    }

    public static function svg(string $url, int $size = 300): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        return $writer->writeString($url, 'UTF-8', ErrorCorrectionLevel::M());
    }

    public static function dataUri(string $url, int $size = 300): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode(self::svg($url, $size));
    }
}
