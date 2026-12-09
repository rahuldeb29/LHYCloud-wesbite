<?php

return [

    'name' => 'LHYcloud',

    /*
     | Brand logo. A local copy at public/assets/brand/logo.png is used
     | when present; otherwise the original logo from lhycloud.com.
     */
    'logo_url' => 'https://lhycloud.com/img/logo.png',

    'account_url' => 'https://accounts.lhycloud.com/handler?ref=lhycloud',

    'documentation_url' => 'https://docs.lhycloud.com/',

    'pricing_url' => '/pricing',

    'support_url' => 'https://lhycloud.com/support/',

    'blog_url' => 'https://blog.lhycloud.com',

    /*
     | Sales and support phone line shown in the header bar. Leave null
     | until LHYcloud confirms a public number and its hours.
     */
    'support_phone' => null,
    'support_hours' => null,

    'community_url' => 'https://community.lhycloud.com',

    'products' => [

        [
            'name' => 'Virtual Private Servers',
            'type' => 'vps',
            'icon' => 'server',
            'description' => 'Scalable virtual servers with full administrative control and flexible resources.',
            'short' => 'Dedicated resources with full root access.',
            'url' => '/products/vps',
            'price' => 5,
            'price_note' => 'per month, billed hourly',
            'features' => [
                'Full root / administrator access',
                'Linux and Windows images',
                'Plesk and cPanel control panels',
                'NVMe SSD storage',
                'Snapshots and automatic backups',
                'Resize as your workload grows',
            ],
        ],

        [
            'name' => 'Public Cloud',
            'type' => 'cloud',
            'icon' => 'cloud',
            'description' => 'On-demand cloud resources with flexible deployments and usage-based billing.',
            'short' => 'On-demand compute with usage-based billing.',
            'url' => '/products/public-cloud',
            'price' => null,
            'price_note' => 'Pay as you go, billed hourly',
            'features' => [
                'Pay-as-you-go, billed per project',
                'OpenStack and Kubernetes APIs',
                'Add or remove instances on demand',
            ],
        ],

        [
            'name' => 'Load Balancers',
            'type' => 'network',
            'icon' => 'network',
            'description' => 'Distribute traffic across servers and improve application availability.',
            'short' => 'Spread traffic and keep applications available.',
            'url' => '/products/load-balancers',
            'price' => 10,
            'price_note' => 'per month',
            'features' => [
                'TCP, HTTP and HTTPS with HTTP/2',
                'TLS termination',
                'Health checks',
                'Private networks',
                'Round robin and least connections',
            ],
        ],

    ],

    'solutions' => [

        [
            'name' => 'Web Hosting',
            'icon' => 'globe',
            'description' => 'Reliable hosting for websites and web applications.',
            'url' => '/solutions/web-hosting',
            'type' => 'web',
            'headline' => 'Websites and web apps that stay up when traffic arrives.',
            'summary' => 'Run your site on a VPS sized to it, then put a load balancer in front when one server is no longer enough.',
            'good_for' => ['Company and portfolio websites', 'WordPress and other CMS sites', 'Web applications and APIs'],
            'built_with' => ['Virtual Private Servers', 'Load Balancers'],
            'cta' => 'Explore web hosting',
        ],

        [
            'name' => 'Video Streaming Hosting',
            'icon' => 'clapperboard',
            'description' => 'Infrastructure for media delivery and live streaming.',
            'url' => '/solutions/video-streaming',
            'type' => 'streaming',
            'headline' => 'Capacity for live streams and growing video libraries.',
            'summary' => 'Add cloud servers for an event and remove them afterwards. You pay for the hours they ran, and the load balancer spreads viewers across them.',
            'good_for' => ['Live events and broadcasts', 'Video-on-demand libraries', 'Media delivery to large audiences'],
            'built_with' => ['Public Cloud', 'Load Balancers', 'Object storage'],
            'cta' => 'Explore streaming hosting',
        ],

        [
            'name' => 'Managed Services',
            'icon' => 'life-buoy',
            'description' => 'Let our team operate and maintain your infrastructure.',
            'url' => '/solutions/managed-services',
            'type' => 'managed',
            'headline' => 'Hand the servers to our team and keep building.',
            'summary' => 'Our engineers set up, patch and monitor the servers you run with us, so your team can stay on the product.',
            'good_for' => ['Teams without a dedicated ops engineer', 'Moving an existing setup to LHYcloud', 'Ongoing updates and maintenance'],
            'built_with' => ['Any LHYcloud product'],
            'cta' => 'Explore managed services',
        ],

    ],

    'resources' => [

        [
            'name' => 'Documentation',
            'icon' => 'book-open',
            'description' => 'Guides and references for every product.',
            'url' => 'https://docs.lhycloud.com/',
        ],

        [
            'name' => 'Community Forums',
            'icon' => 'messages-square',
            'description' => 'Ask questions and share what you build.',
            'url' => 'https://community.lhycloud.com',
        ],

        [
            'name' => 'Blog',
            'icon' => 'newspaper',
            'description' => 'Product news and engineering notes.',
            'url' => 'https://blog.lhycloud.com',
        ],

        [
            'name' => 'Get Support',
            'icon' => 'headset',
            'description' => 'Reach the LHYcloud support team.',
            'url' => 'https://lhycloud.com/support/',
        ],

    ],

    /* Language selector (Google Translate, as on lhycloud.com). */
    'languages' => [
        'en' => 'English',
        'hi' => 'Hindi',
        'es' => 'Spanish',
        'fr' => 'French',
        'it' => 'Italian',
    ],

    /* Tax regions offered by the original tax selector. */
    'tax_regions' => [
        ['id' => 'in', 'label' => 'India', 'rate' => 18, 'tax' => 'GST'],
        ['id' => 'other', 'label' => 'Others', 'rate' => 0, 'tax' => 'tax'],
    ],

    /*
     | "Starts at" prices published on lhycloud.com/pricing (USD, excluding tax).
     */
    'pricing' => [
        ['name' => 'Virtual machines', 'icon' => 'server', 'use' => 'VPS with full root access', 'price' => 5, 'url' => '/products/vps', 'featured' => true,
            'features' => ['Deploy in seconds', 'Scale up on demand', 'Run anything, from busy apps to quiet sites']],
        ['name' => 'Load balancers', 'icon' => 'network', 'use' => 'Spread traffic, terminate TLS', 'price' => 10, 'url' => '/products/load-balancers', 'featured' => true,
            'features' => ["Let's Encrypt and HTTP/2 support", 'Works with servers and Kubernetes', 'Health checks on every target']],
        ['name' => 'Managed databases', 'icon' => 'database', 'use' => 'Databases we operate for you', 'price' => 15, 'url' => null, 'featured' => true,
            'features' => ['PostgreSQL, MySQL and Redis', 'Free daily backups', 'Automated failover']],
        ['name' => 'Managed Kubernetes', 'icon' => 'boxes', 'use' => 'Container clusters', 'price' => 10, 'url' => null, 'featured' => true,
            'features' => ['Free control plane', 'Scales automatically', 'Higher availability by default']],
        ['name' => 'Object storage', 'icon' => 'archive', 'use' => 'S3-compatible, with a built-in CDN', 'price' => 5, 'url' => null],
        ['name' => 'Block storage volumes', 'icon' => 'hard-drive', 'use' => 'Extra disk you can resize and move', 'price' => 10, 'url' => null],
        ['name' => 'Container registry', 'icon' => 'package', 'use' => 'Private container images', 'price' => 0, 'url' => null],
        ['name' => 'App platform', 'icon' => 'rocket', 'use' => 'Deploy apps without managing servers', 'price' => 0, 'url' => null],
    ],

    /*
     | Product directory, grouped as on the pricing page. Prices are the
     | published "starts at" figures; null means free / included.
     */
    'directory' => [
        'Compute' => [
            ['name' => 'Virtual Private Servers', 'icon' => 'server', 'text' => 'Full root access, Linux or Windows', 'price' => 'From $5/mo', 'url' => '/products/vps'],
            ['name' => 'Public Cloud', 'icon' => 'cloud', 'text' => 'On-demand instances, billed hourly', 'price' => 'Pay as you go', 'url' => '/products/public-cloud'],
            ['name' => 'Managed Kubernetes', 'icon' => 'boxes', 'text' => 'Free control plane, scales automatically', 'price' => 'From $10/mo', 'url' => null],
            ['name' => 'App Platform', 'icon' => 'rocket', 'text' => 'Deploy apps without managing servers', 'price' => 'Free to start', 'url' => null],
        ],
        'Data and storage' => [
            ['name' => 'Managed Databases', 'icon' => 'database', 'text' => 'PostgreSQL, MySQL and Redis', 'price' => 'From $15/mo', 'url' => null],
            ['name' => 'Object Storage', 'icon' => 'archive', 'text' => 'S3-compatible, with a built-in CDN', 'price' => 'From $5/mo', 'url' => null],
            ['name' => 'Block Storage', 'icon' => 'hard-drive', 'text' => 'Volumes you can resize and move', 'price' => 'From $10/mo', 'url' => null],
            ['name' => 'Container Registry', 'icon' => 'package', 'text' => 'Private container images', 'price' => 'Free to start', 'url' => null],
        ],
        'Networking' => [
            ['name' => 'Load Balancers', 'icon' => 'network', 'text' => 'TLS termination and health checks', 'price' => 'From $10/mo', 'url' => '/products/load-balancers'],
            ['name' => 'Private Networks', 'icon' => 'waypoints', 'text' => 'Unlimited VPCs, free private transfer', 'price' => 'Included', 'url' => null],
            ['name' => 'Cloud Firewalls', 'icon' => 'shield-check', 'text' => 'Filter traffic before it reaches a server', 'price' => 'Included', 'url' => null],
            ['name' => 'DNS Management', 'icon' => 'globe', 'text' => 'Manage your domains in one place', 'price' => 'Included', 'url' => null],
        ],
    ],

    /* Included at no cost with every account (lhycloud.com/pricing, "Platform benefits"). */
    'platform_benefits' => [
        'Free DNS management',
        'Free cloud firewalls',
        'Free floating IPs on assigned servers',
        'Unlimited VPCs, with free private transfer',
        'Monitoring and alerts at no charge',
        '3 static sites, free',
    ],

    'billing' => [
        'Billed hourly, capped at 672 hours a month',
        '1,000 GB outbound transfer included',
        'Extra transfer at $0.01 per GB',
        'Free DNS management and cloud firewalls',
    ],

    'statistics' => [

        [
            'value' => '4',
            'label' => 'Globally distributed data centres',
        ],

        [
            'value' => '7',
            'label' => 'Countries served',
        ],

        [
            'value' => '2,300',
            'label' => 'Active customers',
        ],

        [
            'value' => '99.95%',
            'label' => 'Uptime SLA',
        ],

    ],

    /*
     | Customer reviews. Add only real, attributable reviews:
     | ['quote' => '…', 'name' => '…', 'role' => '…', 'source' => 'Trustpilot'].
     | While empty, the section shows labelled placeholders in local
     | development and is hidden everywhere else.
     */
    'reviews' => [],
    'reviews_rating' => null,   // e.g. ['score' => '4.6', 'count' => 120, 'source' => 'Trustpilot', 'url' => '…']

    /* Answers drawn only from published LHYcloud pricing and billing terms. */
    'faq' => [
        ['topic' => 'billing', 'q' => 'What if I use a server for less than a month?',
         'a' => 'You pay for the hours it ran. Billing is hourly and stops at 672 hours, so a server that runs all month never costs more than its monthly price.'],
        ['topic' => 'billing', 'q' => 'Do your prices include tax?',
         'a' => 'Prices are shown before tax. Customers in India pay 18% GST; customers elsewhere are charged no tax. Every price shows what it comes to with tax just beneath it; change your region with the tax switch at the top of the page.'],
        ['topic' => 'billing', 'q' => 'How much bandwidth is included?',
         'a' => 'Every server includes at least 1,000 GB of outbound transfer each month. Anything above that is billed at $0.01 per GB, and transfer inside your private networks is free.'],
        ['topic' => 'account', 'q' => 'What is free on every account?',
         'a' => 'DNS management, cloud firewalls, floating IPs assigned to a server, private networks (VPCs), monitoring with alerts, and up to three static sites.'],
        ['topic' => 'managed', 'q' => 'Can your team run the servers for me?',
         'a' => 'Yes. With Managed Services our engineers set up, patch and monitor your servers, and can move an existing setup to LHYcloud for you.'],
        ['topic' => 'account', 'q' => 'Are prices the same in every data centre?',
         'a' => 'Yes. A server costs the same in each of our four data centres.'],
    ],

    /* Platform terms shown under the workbench (from published pricing). */
    'platform_facts' => [
        ['value' => '672 h', 'label' => 'Hourly billing, capped each month'],
        ['value' => '1,000 GB', 'label' => 'Outbound transfer included'],
        ['value' => '$0.01', 'label' => 'Per GB of extra transfer'],
        ['value' => '$0', 'label' => 'DNS management and cloud firewalls'],
    ],

    /*
     * Data-centre markers on the global map, as longitude / latitude.
     * LHYcloud has not published its locations: these are illustrative
     * placements only. Replace with the real sites when confirmed and
     * set 'map_markers_illustrative' to false.
     */
    'map_markers_illustrative' => true,
    'map_markers' => [
        ['lon' => -77, 'lat' => 39],
        ['lon' => 8.7, 'lat' => 50.1],
        ['lon' => 72.9, 'lat' => 19.1],
        ['lon' => 103.8, 'lat' => 1.35],
    ],


    /*
     | Slim announcement in the header bar. Use it for real news only
     | (a new data centre, a new product). Set to null to hide it.
     */
    'announcement' => [
        'text' => 'Billed by the hour, never more than the monthly price.',
        'link' => 'See pricing',
        'url' => '/pricing',
    ],

    /*
     | Data centres shown in the header menu and footer. Left empty until
     | LHYcloud confirms the public locations; nothing renders while empty.
     | Each entry: ['name' => 'City', 'country' => 'Country', 'url' => '...'].
     */
    'data_centres' => [],

    /*
     | Policy pages for the footer (SLA, Privacy, Terms, Grievance officer,
     | Report abuse, Status). Hidden until real URLs are added.
     | Each entry: ['name' => 'Privacy policy', 'url' => 'https://...'].
     */
    'legal_links' => [],

    /*
     | Social profiles for the footer, e.g. ['name' => 'LinkedIn',
     | 'icon' => 'linkedin', 'url' => 'https://...']. Hidden while empty.
     */
    'social_links' => [],
];
