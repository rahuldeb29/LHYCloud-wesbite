@props(['current' => 'vps'])

{{-- VPS or Public Cloud: the two compute products side by side, the current page's column marked. --}}
@php
    $cols = [
        'vps' => ['name' => 'Virtual Private Servers', 'url' => route('product', 'vps')],
        'public-cloud' => ['name' => 'Public Cloud', 'url' => route('product', 'public-cloud')],
    ];
    $rows = [
        ['Best for', 'A steady server you keep running', 'Workloads that change week to week'],
        ['How it grows', 'Add CPU, memory or storage to the server', 'Create and delete instances on demand'],
        ['Billing', 'Hourly, never more than the monthly price', 'Hourly for actual use, one bill per project'],
        ['Starts at', 'From $5/mo', 'Pay as you go'],
        ['You manage it with', 'Root access, Plesk or cPanel', 'OpenStack and Kubernetes APIs'],
    ];
@endphp

<section class="section compare-section" aria-labelledby="compare-title">
    <div class="container">
        <div class="section-head">
            <h2 id="compare-title">VPS or Public Cloud?</h2>
            <div class="head-aside">
                <p>Both run on the same platform at the same prices in every data centre. The difference is how you use them.</p>
            </div>
        </div>

        <div class="compare-wrap">
            <table class="compare">
                <thead>
                    <tr>
                        <td></td>
                        @foreach($cols as $key => $col)
                            <th scope="col" @class(['is-current' => $key === $current])>
                                @if($key === $current)<span class="compare-tag">This page</span>@endif
                                @if($key === $current)
                                    {{ $col['name'] }}
                                @else
                                    <a href="{{ $col['url'] }}">{{ $col['name'] }} <x-lucide-arrow-right aria-hidden="true" /></a>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as [$label, $vps, $cloud])
                        <tr>
                            <th scope="row">{{ $label }}</th>
                            <td @class(['is-current' => $current === 'vps'])>{{ $vps }}</td>
                            <td @class(['is-current' => $current === 'public-cloud'])>{{ $cloud }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
