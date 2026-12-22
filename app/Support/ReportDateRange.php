<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReportDateRange
{
    public static function resolve(Request $request): array
    {
        $tanggalMulai = $request->filled('tanggal_mulai')
            ? trim((string) $request->input('tanggal_mulai'))
            : null;
        $tanggalSelesai = $request->filled('tanggal_selesai')
            ? trim((string) $request->input('tanggal_selesai'))
            : null;

        $validator = Validator::make([
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
        ], [
            'tanggal_mulai' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_selesai' => ['nullable', 'date_format:Y-m-d'],
        ], [
            'tanggal_mulai.date_format' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.date_format' => 'Format tanggal selesai tidak valid.',
        ]);

        $error = $validator->fails() ? $validator->errors()->first() : null;

        if (
            $error === null
            && $tanggalMulai !== null
            && $tanggalSelesai !== null
            && $tanggalSelesai < $tanggalMulai
        ) {
            $error = 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';
        }

        return [
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'error' => $error,
            'periodeLabel' => $error === null
                ? self::formatPeriode($tanggalMulai, $tanggalSelesai)
                : 'Semua Periode',
        ];
    }

    public static function formatPeriode(?string $tanggalMulai, ?string $tanggalSelesai): string
    {
        if ($tanggalMulai !== null && $tanggalSelesai !== null) {
            $mulai = Carbon::parse($tanggalMulai)->format('d-m-Y');
            $selesai = Carbon::parse($tanggalSelesai)->format('d-m-Y');

            return $tanggalMulai === $tanggalSelesai
                ? $mulai
                : $mulai . ' s/d ' . $selesai;
        }

        if ($tanggalMulai !== null) {
            return 'Mulai ' . Carbon::parse($tanggalMulai)->format('d-m-Y');
        }

        if ($tanggalSelesai !== null) {
            return 'Sampai ' . Carbon::parse($tanggalSelesai)->format('d-m-Y');
        }

        return 'Semua Periode';
    }

    public static function buildFilename(
        string $baseName,
        ?string $tanggalMulai,
        ?string $tanggalSelesai,
        string $extension
    ): string {
        if ($tanggalMulai !== null && $tanggalSelesai !== null) {
            $suffix = $tanggalMulai === $tanggalSelesai
                ? $tanggalMulai
                : $tanggalMulai . '-sd-' . $tanggalSelesai;

            return $baseName . '-' . $suffix . '.' . $extension;
        }

        if ($tanggalMulai !== null) {
            return $baseName . '-mulai-' . $tanggalMulai . '.' . $extension;
        }

        if ($tanggalSelesai !== null) {
            return $baseName . '-sampai-' . $tanggalSelesai . '.' . $extension;
        }

        return $baseName . '.' . $extension;
    }

    public static function sanitizeCsvCell($value): string
    {
        $text = (string) $value;

        if ($text !== '' && $text !== '-' && preg_match('/^[=+@\t\r]|^-.+/', $text)) {
            return "'" . $text;
        }

        return $text;
    }

    public static function presets(): array
    {
        $today = now()->toDateString();

        return [
            [
                'label' => 'Semua',
                'mulai' => null,
                'selesai' => null,
            ],
            [
                'label' => 'Hari Ini',
                'mulai' => $today,
                'selesai' => $today,
            ],
            [
                'label' => '7 Hari Terakhir',
                'mulai' => now()->subDays(6)->toDateString(),
                'selesai' => $today,
            ],
            [
                'label' => 'Bulan Ini',
                'mulai' => now()->startOfMonth()->toDateString(),
                'selesai' => now()->endOfMonth()->toDateString(),
            ],
            [
                'label' => 'Tahun Ini',
                'mulai' => now()->startOfYear()->toDateString(),
                'selesai' => now()->endOfYear()->toDateString(),
            ],
        ];
    }
}
