<?php

function academic_icon(string $name, string $class = ''): string
{
    $paths = match ($name) {
        'brand' => '<path d="m2 10 10-5 10 5-10 5z"/><path d="M6 12v5c3 2.5 9 2.5 12 0v-5m4-2v6"/>',
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'people' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/><circle cx="9" cy="7" r="4"/>',
        'person' => '<circle cx="12" cy="7.5" r="3.5"/><path d="M4.5 21v-2a4 4 0 0 1 4-4h7a4 4 0 0 1 4 4v2z"/>',
        'book' => '<path d="M12 6c-3-2.5-6-3-9-2v15c3-1 6-.5 9 2 3-2.5 6-3 9-2V4c-3-1-6-.5-9 2zm0 0v15"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'logout' => '<path d="M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h5m6-5 4-4-4-4m4 4H9"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
        'arrow' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'back' => '<path d="M19 12H5m6-6-6 6 6 6"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/>',
        'edit' => '<path d="M13.5 6.5l4 4M4 20l4.5-1 12-12a2.8 2.8 0 0 0-4-4l-12 12z"/>',
        'delete' => '<path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/>',
        'image' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 16-5-5L6 21"/>',
        'lock' => '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v2"/>',
        default => '',
    };

    return '<svg class="ui-icon ' . esc($class, 'attr') . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
}

function academic_initials(string $name): string
{
    $words = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY);
    $first = mb_substr($words[0] ?? '', 0, 1);
    $second = mb_substr($words[1] ?? '', 0, 1);

    return mb_strtoupper($first . $second);
}
