<?php

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;

class PortalFormat
{
    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public static function formatDate(DateTimeInterface|string|null $date): string
    {
        if ($date === null || $date === '') {
            return '—';
        }

        $carbon = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        return sprintf('%d %s %d', $carbon->day, self::MONTHS[$carbon->month - 1], $carbon->year);
    }

    /**
     * Pola pencarian LIKE portabel untuk MySQL dan PostgreSQL.
     * Backslash ikut di-escape karena menjadi karakter escape bawaan pada kedua DB.
     */
    public static function likePattern(string $query): string
    {
        return '%'.addcslashes(trim($query), '\\%_').'%';
    }

    public static function badgeClass(string $status): string
    {
        return match ($status) {
            'Dibuka', 'Aktif', 'Terbit' => 'bg-success-container text-on-success-container',
            'Prioritas Mitra', 'Sorotan Utama', 'Pengumuman' => 'bg-accent text-on-accent',
            'Segera Ditutup' => 'bg-warning-container text-on-warning-container',
            'Ditutup', 'Nonaktif', 'Draf' => 'bg-light-error-container text-light-on-error-container',
            'admin' => 'bg-light-primary text-light-on-primary',
            'editor', 'berita' => 'bg-light-primary-container text-light-on-primary-container',
            default => 'bg-light-surface-container text-light-on-surface',
        };
    }
}
