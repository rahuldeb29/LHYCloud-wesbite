@props(['crumbs' => [], 'label' => null, 'title', 'lead' => null, 'centered' => false, 'mark' => null, 'fig' => null])

{{-- Inner-page hero: orange field, copy on the left and the page's example on the right. --}}
<section {{ $attributes->class(['page-hero', 'page-hero--centered' => $centered, 'page-hero--split' => isset($aside)]) }} aria-labelledby="page-title">

    <div class="hero-sky" aria-hidden="true">
        <x-brand-cloud class="sky-pc sky-pc--b" :hot="1" :wave="false" blink />
    </div>

    <div class="container page-hero-grid">
        <div class="page-hero-copy">
            @if($crumbs)
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        @foreach($crumbs as $crumb)
                            <li>
                                @if(! empty($crumb['url']))
                                    <a href="{{ $crumb['url'] }}">{{ $crumb['name'] }}</a>
                                @else
                                    <span aria-current="page">{{ $crumb['name'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif

            {{-- $label is kept for callers but no longer drawn: the breadcrumb already names the page. --}}
            <h1 id="page-title">{{ $title }}</h1>

            @if($lead)
                <p class="page-hero-lead">{{ $lead }}</p>
            @endif

            @isset($actions)
                <div class="hero-actions page-hero-actions">{{ $actions }}</div>
            @endisset

            @isset($meta)
                <ul class="page-hero-meta">{{ $meta }}</ul>
            @endisset
        </div>

        @isset($aside)
            <div class="page-hero-aside">
                <div class="hero-mount">
                    <div class="mount-body">{{ $aside }}</div>
                </div>
            </div>
        @endisset
    </div>
</section>
