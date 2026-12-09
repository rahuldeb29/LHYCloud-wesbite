@props(['variant' => 'default'])

@php
    $local = public_path('assets/brand/logo.png');
    $src = file_exists($local) ? asset('assets/brand/logo.png') : config('lhycloud.logo_url');
@endphp

<img src="{{ $src }}"
     alt="LHYcloud"
     width="1115"
     height="224"
     decoding="async"
     {{ $attributes->class(['brand-logo', 'brand-logo--on-dark' => $variant === 'on-dark']) }}>
