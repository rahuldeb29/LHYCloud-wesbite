# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
Two audiences, weighted equally:
- **Developers and startups** who provision and run servers themselves: they want specs, prices, SSH access and docs without a sales call.
- **Small and mid-size business decision makers** choosing hosting, streaming infrastructure or Managed Services, who lean on the LHYcloud team to operate it.
India-first (default tax region India 18% GST), with an "Others 0%" region for international customers.

## Product Purpose
LHYcloud (LHY Technologies) sells cloud infrastructure: Virtual Private Servers, Public Cloud (on-demand compute, usage-based billing) and Load Balancers, plus solutions for Web Hosting, Video Streaming Hosting and Managed Services. The marketing site's job is to get visitors to open an account at the customer portal or contact support.

## Positioning
Straightforward, predictable infrastructure: hourly billing capped monthly, flat pricing across data centres, generous included transfer, and a team that will run it for you (Managed Services) when you don't want to.

## Operating Context
- Customer portal: https://accounts.lhycloud.com (sign up / log in).
- Docs: docs.lhycloud.com; community: community.lhycloud.com; blog: blog.lhycloud.com; support: lhycloud.com/support.
- Web Hosting is served via host.cloudmate.in.
- Site offers Google Translate language switching (EN, HI, ES, FR, IT) and a remembered tax-region selector.

## Capabilities and Constraints
- Stack: Laravel + Blade components + Livewire (InfrastructureBuilder workload explorer) + Alpine.js. Must be preserved.
- Product, solution and resource data live in `config/lhycloud.php`.
- Published "starts at" pricing (lhycloud.com/pricing, confirmed by user for use): virtual machines $5/mo, managed Kubernetes $10/mo, managed databases $15/mo, object storage $5/mo, block storage volumes $10/mo, load balancers $10/mo, container registry $0/mo, app platform $0/mo. Hourly billing capped at 672 hours a month; 1,000 GB/month outbound transfer included; excess $0.01/GB; free DNS management and cloud firewalls. Prices exclude tax.
- Load Balancer features (from product page): TCP/HTTP/HTTPS, HTTP/2, TLS termination, health checks, private networks, proxy protocol, round robin and least-connections.
- VPS features: Linux and Windows images, control panels (Plesk, cPanel), NVMe SSD storage, snapshots and automatic backups.
- Public Cloud: pay-as-you-go, per-project billing, OpenStack and Kubernetes APIs.

## Brand Commitments
- Name styled "LHYcloud". Official logo at `public/assets/brand/logo.png` (orange cloud mark + wordmark).
- Palette is binding: LHYcloud orange, navy and white.
- Hero content centred, no large hero image, subtle decorative clouds.

## Evidence on Hand
- Figures confirmed by user: 4 globally distributed data centres, customers in 7 countries, 2,300 customers, 99.95% uptime SLA.
- No testimonials, customer logos, case studies or named data-centre cities are available: do not invent them.
- No LHYcloud CLI or public API reference is confirmed: code samples must use standard tools (ssh, apt, nginx), not an invented CLI.

## Product Principles
1. Show the real thing: specs, prices and commands over adjectives.
2. Predictability is the promise: every price shows what's included and what's capped.
3. Self-serve and assisted paths sit side by side; neither is hidden.
4. Never fabricate proof.
