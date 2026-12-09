{{-- Sign-up to server in three steps. The sequence is the content, so the steps are numbered. --}}
<section id="get-started" class="section steps-section" aria-labelledby="steps-title">
    <div class="container">
        <div class="steps-card">
            <div class="steps-copy">
                <h2 id="steps-title">Three steps to a running server.</h2>
                <p>No sales call and no contract. The server is billed from its first hour.</p>
                <a href="{{ config('lhycloud.account_url') }}" class="button button-primary">
                    Create your account
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
            </div>

            <ol class="steps-list">
                <li>
                    <span class="step-badge" aria-hidden="true">1</span>
                    <h3>Create your account</h3>
                    <p>Sign up at the customer portal and verify your email.</p>
                </li>
                <li>
                    <span class="step-badge" aria-hidden="true">2</span>
                    <h3>Pick a server</h3>
                    <p>Choose a size, an image and a data centre. Same price in each.</p>
                </li>
                <li>
                    <span class="step-badge" aria-hidden="true">3</span>
                    <h3>Connect and deploy</h3>
                    <p>SSH in with full root access and run what you need.</p>
                </li>
            </ol>
        </div>
    </div>
</section>
