<?php

/**
 * Mengembalikan class CSS badge berdasarkan status peminjaman.
 */
function getLoanBadgeClass(string $status): string
{
    $map = [
        'disetujui' => 'badge-green',
        'ditolak' => 'badge-red',
        'dikembalikan' => 'badge-blue',
        'pending' => 'badge-yellow',
    ];
    return $map[$status] ?? 'badge-yellow';
}

/**
 * Mengembalikan class CSS badge berdasarkan status aset.
 */
function getAsetBadgeClass(string $status): string
{
    $map = [
        'tersedia' => 'badge-green',
        'dipakai' => 'badge-blue',
        'maintenance' => 'badge-yellow',
        'afkir' => 'badge-red',
    ];
    return $map[$status] ?? 'badge-gray';
}

/**
 * Mengembalikan class CSS badge berdasarkan status pemeliharaan.
 */
function getMaintenanceBadgeClass(string $status): string
{
    $map = [
        'menunggu' => 'badge-yellow',
        'diproses' => 'badge-blue',
        'selesai' => 'badge-green',
    ];
    return $map[$status] ?? 'badge-gray';
}
