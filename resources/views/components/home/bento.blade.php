{{--
    Included with every account: a price ledger rather than feature cards.
    Every row is from LHYcloud's published platform benefits and billing terms.
--}}
@php
    $rows = [
        ['DNS management', 'Every domain on your account, managed in one place', '$0'],
        ['Cloud firewalls', 'Rules that filter traffic before it reaches a server', '$0'],
        ['Floating IPs', 'On any server they are assigned to', '$0'],
        ['Private networks', 'Unlimited VPCs; transfer inside them is free', '$0'],
        ['Monitoring and alerts', 'For every server on the account', '$0'],
        ['Static sites', 'Up to three', '$0'],
        ['Outbound transfer', '1,000 GB per server each month, then $0.01 per GB', 'Included'],
    ];
@endphp

<section id="included" class="section included-section" aria-labelledby="included-title">
    <div class="container ledger2">
        <div class="ledger2-copy">
            <h2 id="included-title">What the server price already covers.</h2>
            <p>These come with every account. They are not add-ons, and they do not appear on your bill.</p>
            <p class="ledger2-help">Rather not run it yourself? <a href="{{ collect(config('lhycloud.solutions'))->firstWhere('type', 'managed')['url'] ?? config('lhycloud.support_url') }}" class="text-link"><span>Managed Services</span><x-lucide-arrow-right aria-hidden="true" /></a></p>
        </div>
        <table class="ledger2-table">
            <caption class="sr-only">Included with every account, and what it costs</caption>
            <thead>
                <tr><th scope="col">Service</th><th scope="col">Details</th><th scope="col">Price</th></tr>
            </thead>
            <tbody>
                @foreach($rows as [$name, $detail, $price])
                    <tr>
                        <th scope="row">{{ $name }}</th>
                        <td>{{ $detail }}</td>
                        <td class="ledger2-price">{{ $price }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
