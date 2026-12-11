<?php

function rupiah(int|string $amount): string
{
    return 'Rp' . number_format((int) $amount, 0, ',', '.');
}

function product_image(?string $image): string
{
    return $image ? base_url('uploads/products/' . rawurlencode($image)) : base_url('assets/product-placeholder.webp');
}

function status_class(string $status): string
{
    return match ($status) {
        'Completed' => 'text-bg-success',
        'Processing' => 'text-bg-primary',
        'Cancelled' => 'text-bg-secondary',
        default => 'text-bg-warning',
    };
}

function old_text(string $name, string|int|null $default = null): string
{
    $value = old($name, $default, false);
    return is_scalar($value) ? esc((string) $value) : '';
}

