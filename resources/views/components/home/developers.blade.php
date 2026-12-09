@php
    $tabs = [
        'quickstart' => ['label' => 'Quickstart', 'icon' => 'play'],
        'ssh' => ['label' => 'SSH access', 'icon' => 'key-round'],
        'examples' => ['label' => 'Web server', 'icon' => 'code-xml'],
    ];
@endphp

<section id="developers" class="section developers-section" aria-labelledby="developers-title">
    <div class="container developer-grid">

        <div class="developer-intro">
            <h2 id="developers-title">From <span class="nowrap">sign-up</span> to SSH in a few commands.</h2>
            <p class="lede">Every server is a standard Linux or Windows machine you fully control. Use the tools you already know, and the docs when you need them.</p>

            <ul class="resource-list">
                @foreach(config('lhycloud.resources') as $resource)
                    <li>
                        <a href="{{ $resource['url'] }}">
                            <span class="r-icon">
                                <x-dynamic-component :component="'lucide-'.$resource['icon']" aria-hidden="true" />
                            </span>
                            <span>
                                <strong>{{ $resource['name'] }}</strong>
                                <small>{{ $resource['description'] }}</small>
                            </span>
                            <x-lucide-arrow-right class="r-arrow" aria-hidden="true" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="workspace"
             x-data="{
                tab: 'quickstart',
                copied: false,
                copy() {
                    const text = this.$refs['pre_' + this.tab].innerText
                        .split('\n')
                        .filter(l => l.trim() && ! l.trim().startsWith('#'))
                        .map(l => l.replace(/^\$\s*/, ''))
                        .join('\n');
                    navigator.clipboard?.writeText(text).then(() => {
                        this.copied = true;
                        setTimeout(() => this.copied = false, 1600);
                    }).catch(() => {});
                },
             }">

            <div class="terminal">
                <div class="terminal-header">
                    <div class="terminal-controls" aria-hidden="true"><i></i><i></i><i></i></div>
                    <div class="terminal-tabs" role="tablist" aria-label="Example commands">
                        @foreach($tabs as $key => $t)
                            <button type="button" role="tab"
                                    id="term-tab-{{ $key }}"
                                    aria-controls="term-panel-{{ $key }}"
                                    :aria-selected="tab === '{{ $key }}'"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    @click="tab = '{{ $key }}'">
                                <x-dynamic-component :component="'lucide-'.$t['icon']" aria-hidden="true" />
                                <span>{{ $t['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                    <button type="button" class="copy-button" @click="copy()" aria-live="polite">
                        <x-lucide-copy x-show="! copied" aria-hidden="true" />
                        <x-lucide-check x-show="copied" x-cloak aria-hidden="true" />
                        <span x-text="copied ? 'Copied' : 'Copy'">Copy</span>
                    </button>
                </div>

                <div class="terminal-body">
<pre id="term-panel-quickstart" role="tabpanel" aria-labelledby="term-tab-quickstart" x-ref="pre_quickstart" x-show="tab === 'quickstart'"><code><span class="code-comment"># Connect to your new server</span>
<span class="code-prompt">$</span> <span class="code-command">ssh</span> root@203.0.113.24

<span class="code-comment"># Bring Ubuntu up to date</span>
<span class="code-prompt">$</span> <span class="code-command">sudo</span> apt update && sudo apt upgrade -y</code></pre>
<pre id="term-panel-ssh" role="tabpanel" aria-labelledby="term-tab-ssh" x-ref="pre_ssh" x-show="tab === 'ssh'" x-cloak><code><span class="code-comment"># Create a key pair on your machine</span>
<span class="code-prompt">$</span> <span class="code-command">ssh-keygen</span> -t ed25519 -C "you@example.com"

<span class="code-comment"># Copy it to the server, then log in with it</span>
<span class="code-prompt">$</span> <span class="code-command">ssh-copy-id</span> root@203.0.113.24
<span class="code-prompt">$</span> <span class="code-command">ssh</span> -i ~/.ssh/id_ed25519 root@203.0.113.24</code></pre>
<pre id="term-panel-examples" role="tabpanel" aria-labelledby="term-tab-examples" x-ref="pre_examples" x-show="tab === 'examples'" x-cloak><code><span class="code-comment"># Install and start Nginx</span>
<span class="code-prompt">$</span> <span class="code-command">sudo</span> apt install nginx -y
<span class="code-prompt">$</span> <span class="code-command">sudo</span> systemctl enable --now nginx

<span class="code-comment"># Open the firewall for web traffic</span>
<span class="code-prompt">$</span> <span class="code-command">sudo</span> ufw allow 'Nginx Full'</code></pre>
                </div>
            </div>

            <aside class="server-card" aria-label="Example server details">
                <header>
                    <div>
                        <strong>web-01</strong>
                        <small>Virtual Private Server</small>
                    </div>
                    <span class="status"><i aria-hidden="true"></i> Running</span>
                </header>
                <dl>
                    <div><dt>Image</dt><dd>Ubuntu 24.04</dd></div>
                    <div><dt>vCPU</dt><dd>4</dd></div>
                    <div><dt>Memory</dt><dd>8 GB</dd></div>
                    <div><dt>Storage</dt><dd>80 GB NVMe</dd></div>
                    <div><dt>IPv4</dt><dd>203.0.113.24</dd></div>
                </dl>
                <small class="example-tag">Example values for illustration</small>
            </aside>

            <a class="deploy-card" href="{{ config('lhycloud.documentation_url') }}">
                <span class="dc-icon"><x-lucide-book-open aria-hidden="true" /></span>
                <span>
                    <strong>Step-by-step guides</strong>
                    <span>Deploy your first server with the docs</span>
                </span>
            </a>
        </div>

    </div>
</section>
