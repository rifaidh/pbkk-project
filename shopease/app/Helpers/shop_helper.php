<?php

use App\Models\OrderModel;

function rupiah(float|int|string|null $amount): string
{
    $number = (float) $amount;
    return 'Rp' . number_format($number, abs($number - round($number)) < 0.00001 ? 0 : 2, ',', '.');
}

function order_label(?string $status): string
{
    return OrderModel::STATUSES[$status] ?? ($status ?? '—');
}

function payment_label(?string $status): string
{
    return [
        'unpaid' => 'Belum dibayar', 'submitted' => 'Bukti terkirim',
        'verified' => 'Terverifikasi', 'rejected' => 'Bukti ditolak',
    ][$status ?? 'unpaid'] ?? '—';
}

function product_image(?string $image): ?string
{
    if (!$image) {
        return null;
    }
    return base_url('uploads/products/' . rawurlencode(basename($image)));
}
