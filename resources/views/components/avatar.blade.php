@props([
    'name' => '',
    'src' => null,
    'size' => 40,
])

@php
    $cleanName = trim((string) $name);
    $parts = $cleanName !== ''
        ? preg_split('/[\s.]+/u', $cleanName, -1, PREG_SPLIT_NO_EMPTY)
        : [];

    if (count($parts) >= 2) {
        $initials = mb_strtoupper(
            mb_substr($parts[0], 0, 1, 'UTF-8') . mb_substr(end($parts), 0, 1, 'UTF-8'),
            'UTF-8'
        );
    } elseif (count($parts) === 1) {
        $initials = mb_strtoupper(mb_substr($parts[0], 0, 1, 'UTF-8'), 'UTF-8');
    } else {
        $initials = '?';
    }

    $palette = [
        ['bg' => '#e0e7ff', 'text' => '#3730a3'], // indigo
        ['bg' => '#dbeafe', 'text' => '#1e40af'], // blue
        ['bg' => '#cffafe', 'text' => '#155e75'], // cyan
        ['bg' => '#d1fae5', 'text' => '#065f46'], // emerald
        ['bg' => '#fef3c7', 'text' => '#92400e'], // amber
        ['bg' => '#fce7f3', 'text' => '#9d174d'], // pink
        ['bg' => '#ede9fe', 'text' => '#5b21b6'], // violet
        ['bg' => '#ffedd5', 'text' => '#9a3412'], // orange
    ];

    $hash = $cleanName !== '' ? abs(crc32(mb_strtolower($cleanName, 'UTF-8'))) : 0;
    $colors = $palette[$hash % count($palette)];
    $sizePx = (int) $size;
    $fontSize = max(11, (int) round($sizePx * 0.36));
@endphp

@if(!empty($src))
    <img src="{{ $src }}"
         alt="{{ $cleanName ?: 'Avatar' }}"
         width="{{ $sizePx }}"
         height="{{ $sizePx }}"
         {{ $attributes->merge([
             'class' => 'rounded-circle flex-shrink-0 object-fit-cover border',
             'style' => "width: {$sizePx}px; height: {$sizePx}px; object-fit: cover;"
         ]) }}>
@else
    <span role="img"
          aria-label="{{ $cleanName ?: 'Avatar' }}"
          title="{{ $cleanName }}"
          {{ $attributes->merge([
              'class' => 'rounded-circle d-inline-flex align-items-center justify-content-center font-weight-bold flex-shrink-0 select-none',
              'style' => "width: {$sizePx}px; height: {$sizePx}px; background-color: {$colors['bg']}; color: {$colors['text']}; font-size: {$fontSize}px; line-height: 1; letter-spacing: 0.5px;"
          ]) }}>{{ $initials }}</span>
@endif
