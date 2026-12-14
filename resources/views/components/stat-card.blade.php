{{-- tone: good | warn | bad | info | neutral | brand --}}
@props([
    'href'    => null,
    'icon'    => 'fas fa-circle',
    'tone'    => 'neutral',
    'value'   => 0,
    'label'   => '',
    'sub'     => null,
    'subIcon' => 'fas fa-circle',
])
@php $tag = $href ? 'a' : 'div'; @endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif class="stat-card tone-{{ $tone }}">
    <div class="stat-icon chip"><i class="{{ $icon }}"></i></div>
    <div class="stat-val tone-value">{{ $value }}</div>
    <div class="stat-lbl">{{ $label }}</div>
    @if($sub)
        <div class="stat-sub"><i class="{{ $subIcon }} tone-dot"></i> {{ $sub }}</div>
    @endif
</{{ $tag }}>
