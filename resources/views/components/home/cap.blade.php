@props(['tone' => 'light'])

{{--
    The 672-hour cap, LHYcloud's one idea, drawn as a month: billed hours in orange
    up to the cap, the rest of the month hatched and free.
--}}
<section @class(['cap-section', 'cap-section--dark' => $tone === 'dark']) aria-labelledby="cap-title">
    <div class="container cap">
        <div class="cap-figure">
            <strong>672</strong>
            <span>hours, then the bill stops</span>
        </div>
        <div class="cap-copy">
            <h2 id="cap-title">A month has up to 744 hours. You pay for 672 at most.</h2>
            <p>Every server is billed by the hour until it reaches 672 hours in a month. The clock keeps running after that and the bill does not, so a $5 server costs $5 at most, in each of our four data centres.</p>
        </div>
        <figure class="cap-bar" aria-hidden="true">
            <div class="cap-track"><span class="cap-billed"></span><span class="cap-free"></span></div>
            <div class="cap-scale">
                <span>1st, hour 0</span>
                <span class="cap-at">672 h · bill stops</span>
                <span>31st, hour 744</span>
            </div>
        </figure>
    </div>
</section>
