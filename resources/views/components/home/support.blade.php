{{-- Support: people and resources, with the Managed Services guarantees --}}
<section id="support" class="section support-section" aria-labelledby="support-title">
    <div class="container support">

        <figure class="support-photo is-scene">
            <x-iso-scene type="support" />
            <figcaption class="support-badge">
                <strong>15 min</strong>
                <span>incident response with Managed Services, at any hour</span>
            </figcaption>
        </figure>

        <div class="support-copy">
            <h2 id="support-title">Help from people who know servers.</h2>
            <p>When you want a hand, our team is there. With Managed Services they look after the servers for you, around the clock.</p>

            <ul class="support-list">
                <li>
                    <x-lucide-life-buoy aria-hidden="true" />
                    <div><strong>Support team</strong><span>Reach the LHYcloud support team with any question.</span></div>
                    <a href="{{ config('lhycloud.support_url') }}" aria-label="Contact support"><x-lucide-arrow-up-right aria-hidden="true" /></a>
                </li>
                <li>
                    <x-lucide-headset aria-hidden="true" />
                    <div><strong>24/7 team with Managed Services</strong><span>Reach us by phone and email, every day of the year.</span></div>
                    <a href="{{ route('solution', 'managed-services') }}" aria-label="About Managed Services"><x-lucide-arrow-right aria-hidden="true" /></a>
                </li>
            </ul>
        </div>

    </div>
</section>
