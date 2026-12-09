@props(['scene' => null, 'solution' => null, 'product' => null, 'src' => null, 'alt' => '', 'label', 'title', 'id', 'reverse' => false])

{{--
    An isometric scene beside a short block of copy. Used on product and solution pages.
    Pass scene (an x-iso-scene type), solution (an x-solution-illustration type)
    or product (an x-product-illustration type);
    src and alt remain for a genuine photograph, should one ever be needed.
--}}
<section class="section psplit-section" aria-labelledby="{{ $id }}">
    <div @class(['container', 'psplit', 'psplit--reverse' => $reverse])>
        <figure @class(['psplit-photo', 'is-scene' => $scene || $solution || $product])>
            @if($product)
                <x-product-illustration :type="$product" />
            @elseif($solution)
                <x-solution-illustration :type="$solution" />
            @elseif($scene)
                <x-iso-scene :type="$scene" />
            @elseif($src)
                <img src="{{ asset('assets/img/'.$src) }}" alt="{{ $alt }}"
                     loading="{{ request()->has('capture') ? 'eager' : 'lazy' }}"
                     decoding="{{ request()->has('capture') ? 'sync' : 'async' }}" width="1400" height="1050">
            @endif
        </figure>
        <div class="psplit-copy">
            <h2 id="{{ $id }}">{{ $title }}</h2>
            {{ $slot }}
        </div>
    </div>
</section>
