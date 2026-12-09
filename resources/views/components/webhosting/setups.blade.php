@php
    // Starting prices, as published in config/lhycloud.php
    $vps = 5;      // Virtual Private Servers, from $5/mo
    $lb  = 10;     // Load Balancers, from $10/mo
    $db  = 15;     // Managed databases, from $15/mo

    $setups = [
        [
            'name' => 'One site',
            'for'  => 'Company sites, portfolios and blogs.',
            'items' => [['1 × Virtual Private Server', $vps]],
            'url' => route('product', 'vps'),
        ],
        [
            'name' => 'Site and database',
            'for'  => 'WordPress and online stores that keep orders in a database.',
            'items' => [['1 × Virtual Private Server', $vps], ['1 × Managed database', $db]],
            'url' => route('pricing'),
        ],
        [
            'name' => 'Always on',
            'for'  => 'Sites that must stay up when one server goes down.',
            'items' => [['2 × Virtual Private Servers', $vps * 2], ['1 × Load Balancer', $lb]],
            'url' => route('product', 'load-balancers'),
        ],
    ];
@endphp

{{-- Web hosting: three common setups, priced from the published starting prices --}}
<section class="section setups-section" aria-labelledby="setups-title">
    <div class="container">
        <div class="setups-head">
            <div>
                <h2 id="setups-title">Pick a starting point.</h2>
            </div>
            <p>Each setup is built from products you can resize or add to later. Prices are the starting monthly prices, billed by the hour.</p>
        </div>

        <ol class="setups">
            @foreach($setups as $setup)
                @php $total = array_sum(array_column($setup['items'], 1)); @endphp
                <li class="setup">
                    <span class="setup-step">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $setup['name'] }}</h3>
                    <p class="setup-for">{{ $setup['for'] }}</p>
                    <ul class="setup-items">
                        @foreach($setup['items'] as [$item, $price])
                            <li><span>{{ $item }}</span><b>${{ $price }}</b></li>
                        @endforeach
                    </ul>
                    <p class="setup-total"><small>From</small> <strong>${{ $total }}</strong><small>/mo</small></p>
                    <p class="setup-tax"><x-tax-note :amount="$total" per="/mo" /></p>
                    <a href="{{ $setup['url'] }}" class="text-link"><span>See what’s included</span><x-lucide-arrow-right aria-hidden="true" /></a>
                </li>
            @endforeach
        </ol>

        <p class="setups-note">1,000 GB of outbound transfer included with every server, then $0.01 per GB. <span x-data x-text="$store.tax.listNote">Prices before tax. India adds 18% GST.</span></p>
    </div>
</section>
