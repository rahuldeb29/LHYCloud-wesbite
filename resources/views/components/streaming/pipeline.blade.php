{{-- Video streaming: the path a stream takes, mapped to LHYcloud products --}}
<section class="section signal-section" aria-labelledby="signal-title" data-inview>
    <div class="container">
        <div class="signal-head">
            <h2 id="signal-title">From your encoder<br>to every screen.</h2>
            <p>A typical live setup on LHYcloud. Bring the encoding software you already use; we provide the servers, the load balancing and the storage around it.</p>
        </div>

        <ol class="signal">
            <li class="signal-node">
                <span class="signal-step">01 · Ingest</span>
                <span class="signal-icon"><x-lucide-video aria-hidden="true" /></span>
                <h3>Your encoder</h3>
                <p>OBS, FFmpeg or your own software pushes the stream to your origin.</p>
                <span class="signal-tag signal-tag--you">Yours</span>
            </li>
            <li class="signal-node signal-node--hot">
                <span class="signal-step">02 · Origin</span>
                <span class="signal-icon"><x-lucide-cloud aria-hidden="true" /></span>
                <h3>Origin servers</h3>
                <p>Receive the stream and package it for playback. Add more for a big night.</p>
                <a class="signal-tag" href="{{ route('product', 'public-cloud') }}">Public Cloud</a>
            </li>
            <li class="signal-node">
                <span class="signal-step">03 · Balance</span>
                <span class="signal-icon"><x-lucide-network aria-hidden="true" /></span>
                <h3>Load balancer</h3>
                <p>Spreads viewers across healthy origins. Failed ones drop out of rotation.</p>
                <a class="signal-tag" href="{{ route('product', 'load-balancers') }}">Load Balancers</a>
            </li>
            <li class="signal-node">
                <span class="signal-step">04 · Watch</span>
                <span class="signal-icon"><x-lucide-monitor-play aria-hidden="true" /></span>
                <h3>Viewers</h3>
                <p>Phones, TVs and browsers. Transfer past 1,000 GB per server is $0.01/GB.</p>
                <span class="signal-tag signal-tag--you">Your audience</span>
            </li>
        </ol>

        <div class="signal-branch">
            <span class="signal-branch-line" aria-hidden="true"></span>
            <div class="signal-node signal-node--side">
                <span class="signal-step">05 · Replay</span>
                <span class="signal-icon"><x-lucide-archive aria-hidden="true" /></span>
                <div>
                    <h3>Recordings and on-demand video</h3>
                    <p>Keep replays in S3-compatible Object Storage with a built-in CDN, from $5/mo.</p>
                </div>
            </div>
        </div>
        <p class="signal-note">Illustrative setup. Your exact layout depends on your software and audience.</p>
    </div>
</section>
