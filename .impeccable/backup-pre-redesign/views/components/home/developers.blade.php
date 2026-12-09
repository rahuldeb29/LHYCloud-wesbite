
<section id="developers" class="section developers-section">

    <div class="container developer-grid">

        <div>

            <div class="eyebrow">

                <span></span>

                BUILD & DEPLOY

            </div>

            <h2>Built for developers.</h2>

            <p class="section-description">

                Clear documentation, practical guides and
                resources to get your infrastructure running.

            </p>

            <a href="{{ config('lhycloud.documentation_url') }}"
               class="button button-outline-orange button-small">

                View documentation

                <x-lucide-arrow-right />

            </a>

        </div>

        <div class="developer-workspace"
             x-data="{ tab: 'quickstart' }">

            <div class="documentation-menu">

                <h3>

                    <x-lucide-book-open />

                    Documentation

                </h3>

                <button type="button"
                        @click="tab = 'quickstart'"
                        :class="{ active: tab === 'quickstart' }">

                    <x-lucide-play />

                    Quickstart

                </button>

                <button type="button"
                        @click="tab = 'ssh'"
                        :class="{ active: tab === 'ssh' }">

                    <x-lucide-terminal />

                    SSH Access

                </button>

                <button type="button"
                        @click="tab = 'examples'"
                        :class="{ active: tab === 'examples' }">

                    <x-lucide-code-xml />

                    Examples

                </button>

            </div>

            <div class="terminal">

                <div class="terminal-header">

                    <div class="terminal-controls">

                        <i></i>
                        <i></i>
                        <i></i>

                    </div>

                    <span>Example Linux terminal</span>

                </div>

                <div class="terminal-body">

                    <pre x-show="tab === 'quickstart'"><code><span class="code-comment"># Connect to your virtual server</span>
<span class="code-command">ssh</span> user@your-server-ip

<span class="code-comment"># Update packages on Ubuntu</span>
sudo apt update
sudo apt upgrade</code></pre>

                    <pre x-show="tab === 'ssh'" x-cloak><code><span class="code-comment"># Generate your SSH key</span>
ssh-keygen -t ed25519

<span class="code-comment"># Connect using your SSH key</span>
ssh -i ~/.ssh/id_ed25519 user@your-server-ip</code></pre>

                    <pre x-show="tab === 'examples'" x-cloak><code><span class="code-comment"># Install Nginx on Ubuntu</span>
sudo apt install nginx

<span class="code-comment"># Check service status</span>
systemctl status nginx</code></pre>

                </div>

            </div>

        </div>

    </div>

</section>
