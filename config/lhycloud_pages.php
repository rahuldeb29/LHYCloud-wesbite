<?php

/*
 | Content for the product and solution pages.
 |
 | Facts come from LHYcloud's published product, solution and pricing pages.
 | Text on lhycloud.com that names other providers (OVHcloud, Hetzner) or
 | quotes other companies' customers has been left out, as has the VPS
 | page's "unlimited traffic" line, which contradicts the 1,000 GB allowance
 | on the pricing page.
 */

return [

    'products' => [

        'vps' => [
            'name' => 'Virtual Private Servers',
            'mark' => 'root@vps',
            'type' => 'vps',
            'icon' => 'server',
            'title' => 'Virtual Private Servers (VPS)',
            'meta' => 'VPS from $5/mo with root access, NVMe SSD storage, Linux or Windows, backups and snapshots. Billed hourly, capped monthly.',
            'headline' => 'Your own server, ready in minutes.',
            'lead' => 'A virtual server with full root or administrator access, NVMe SSD storage and room to grow. Billed by the hour, and never more than the monthly price.',
            'price' => 5,
            'price_note' => 'per month, billed hourly',
            'features_title' => 'What every VPS includes.',
            'features_lede' => 'Root access, NVMe SSD storage, backups and snapshots, on Linux or Windows.',
            'features' => [
                ['icon' => 'trending-up', 'title' => 'Scale as you grow', 'text' => 'Add CPU, memory or storage when your project needs it. You only pay for what you use.'],
                ['icon' => 'cpu', 'title' => 'Fast hardware', 'text' => 'Next-generation Intel processors and NVMe SSD storage on resilient infrastructure.'],
                ['icon' => 'terminal', 'title' => 'Full control', 'text' => 'Root or administrator access to a server environment that is yours alone.'],
                ['icon' => 'layers', 'title' => 'Linux, Windows and control panels', 'text' => 'Start from a pre-installed Linux or Windows image, with Plesk or cPanel if you want one.'],
                ['icon' => 'history', 'title' => 'Backups and snapshots', 'text' => 'Automatic backups on a schedule, plus snapshots you can take in a few clicks.'],
                ['icon' => 'shield-check', 'title' => 'Built for production', 'text' => 'Low-latency infrastructure for production and staging, backed by a 99.95% uptime SLA.'],
            ],
            'uses' => ['Websites and online stores', 'Business applications in production', 'Staging and test environments'],
            'faq' => [
                ['q' => 'What is a VPS?', 'a' => 'A virtual private server is a share of a physical server with its own guaranteed resources and operating system. You get full administrator access without having to look after the hardware underneath.'],
                ['q' => 'Can I host several websites on one VPS?', 'a' => 'Yes. It is your own server, so you can run as many sites and applications as its resources allow.'],
                ['q' => 'How is a VPS different from Public Cloud?', 'a' => 'A VPS is a single server that you size and keep. Public Cloud lets you create and delete many instances on demand, grouped into projects and billed by usage.'],
                ['q' => 'How am I billed?', 'a' => 'By the hour, with a cap of 672 hours a month. A server that runs all month costs its monthly price and never more.'],
            ],
            'related' => ['products' => ['load-balancers', 'public-cloud'], 'solutions' => ['web-hosting', 'managed-services']],
        ],

        'public-cloud' => [
            'name' => 'Public Cloud',
            'mark' => 'on demand',
            'type' => 'cloud',
            'icon' => 'cloud',
            'title' => 'Public Cloud',
            'meta' => 'On-demand cloud instances billed by usage, grouped into projects, with OpenStack and Kubernetes APIs.',
            'headline' => 'Cloud capacity on demand, billed by what you use.',
            'lead' => 'Create instances when you need them and delete them when you don’t. Resources are grouped into projects, each with its own bill, and everything is programmable through standard APIs.',
            'price' => null,
            'price_note' => 'Pay as you go, billed hourly',
            'features_title' => 'How Public Cloud works for you.',
            'features_lede' => 'Projects with their own bills, usage forecasts and standard APIs, charged for actual use.',
            'features' => [
                ['icon' => 'gauge', 'title' => 'Pay as you go', 'text' => 'No commitments and no idle infrastructure. Create and delete resources as you need them and pay only for actual usage.'],
                ['icon' => 'folder-kanban', 'title' => 'One bill per project', 'text' => 'Group resources into projects by team or client, and get a separate bill for each at the end of the month.'],
                ['icon' => 'bell', 'title' => 'Forecasts and alerts', 'text' => 'See a forecast of your usage and set alerts before costs drift.'],
                ['icon' => 'code', 'title' => 'Standard APIs', 'text' => 'OpenStack for infrastructure and Kubernetes for containers, so you can automate with tools you already use.'],
                ['icon' => 'receipt', 'title' => 'No charges you can’t control', 'text' => 'We don’t bill for things outside your control, such as API calls.'],
                ['icon' => 'trending-up', 'title' => 'Small project to large deployment', 'text' => 'Start with a single instance and grow to large deployments on the same platform.'],
            ],
            'uses' => ['Workloads that change week to week', 'Short-lived environments and batch jobs', 'Container platforms on Kubernetes'],
            'faq' => [
                ['q' => 'When should I choose Public Cloud over a VPS?', 'a' => 'When your capacity changes often. Public Cloud suits workloads you scale up and down, while a VPS suits a steady server you keep running.'],
                ['q' => 'How does billing work?', 'a' => 'Resources are billed by the hour for actual use and grouped by project, so each project gets its own bill at the end of the month.'],
                ['q' => 'Can I automate my infrastructure?', 'a' => 'Yes. Public Cloud services are available through OpenStack and Kubernetes APIs, so you can manage them with the tools that suit you.'],
            ],
            'related' => ['products' => ['vps', 'load-balancers'], 'solutions' => ['video-streaming', 'managed-services']],
        ],

        'load-balancers' => [
            'name' => 'Load Balancers',
            'mark' => 'round robin',
            'type' => 'network',
            'icon' => 'network',
            'title' => 'Load Balancers',
            'meta' => 'Managed load balancers from $10/mo: TCP, HTTP and HTTPS with HTTP/2, TLS termination, health checks and private networks.',
            'headline' => 'Spread the traffic. Keep the app up.',
            'lead' => 'Distribute traffic across your servers automatically, terminate TLS in one place, and take unhealthy servers out of rotation before users notice.',
            'price' => 10,
            'price_note' => 'per month',
            'features_title' => 'What every load balancer does.',
            'features_lede' => 'TCP, HTTP and HTTPS balancing, TLS termination and health checks, run for you.',
            'features' => [
                ['icon' => 'git-branch', 'title' => 'TCP, HTTP and HTTPS', 'text' => 'Balance any TCP traffic as well as HTTP and HTTPS. HTTP/2 is used by default when the client supports it.'],
                ['icon' => 'shield-check', 'title' => 'Fully managed', 'text' => 'We run the load balancer for you on an automated system that keeps it up and running.'],
                ['icon' => 'lock', 'title' => 'TLS termination', 'text' => 'Offload TLS decryption to free up your servers, or pass encrypted traffic straight through.'],
                ['icon' => 'activity', 'title' => 'Health checks', 'text' => 'Active checks you configure, plus passive checks on every request, so traffic only reaches healthy servers.'],
                ['icon' => 'waypoints', 'title' => 'Private networks', 'text' => 'Make the load balancer the single public entry point and keep your servers on a private network.'],
                ['icon' => 'zap', 'title' => 'Ready in seconds', 'text' => 'Create one in seconds. Configuration changes apply almost instantly, and the proxy protocol passes client IPs through.'],
            ],
            'uses' => ['Websites that outgrow one server', 'APIs that need zero-downtime deploys', 'A single secure entry point to a private network'],
            'faq' => [
                ['q' => 'Which balancing algorithms can I use?', 'a' => 'Round robin and least connections.'],
                ['q' => 'Can traffic stay encrypted all the way to my servers?', 'a' => 'Yes. You can terminate TLS on the load balancer, or pass the encrypted traffic through to your application servers.'],
                ['q' => 'How quickly do changes take effect?', 'a' => 'A new load balancer is ready in a few seconds, and configuration changes are applied almost instantly.'],
                ['q' => 'Can my servers see the visitor’s IP address?', 'a' => 'Yes. Enable the proxy protocol to pass connection information, including the client IP, through to your servers.'],
            ],
            'related' => ['products' => ['vps', 'public-cloud'], 'solutions' => ['web-hosting', 'video-streaming']],
        ],

    ],

    'solutions' => [

        'web-hosting' => [
            'name' => 'Web Hosting',
            'mark' => 'https://',
            'type' => 'web',
            'icon' => 'globe',
            'title' => 'Web Hosting',
            'meta' => 'Host websites and web apps on LHYcloud: a VPS sized to your site, with a load balancer when one server is no longer enough.',
            'headline' => 'Websites and web apps that stay up when traffic arrives.',
            'lead' => 'Run your site on a VPS sized to it, then put a load balancer in front when one server is no longer enough.',
            'steps' => [
                ['title' => 'Start on one server', 'text' => 'Pick a VPS for your site, with Linux or Windows and Plesk or cPanel if you want a control panel.'],
                ['title' => 'Grow the server', 'text' => 'Add CPU, memory or storage as traffic grows. Backups and snapshots keep your data safe along the way.'],
                ['title' => 'Add a load balancer', 'text' => 'When one server isn’t enough, run two behind a load balancer with TLS termination and health checks.'],
            ],
            'highlight' => ['value' => '$5', 'label' => 'a month for the server your site starts on'],
            'built_with' => ['vps', 'load-balancers'],
            'faq' => [
                ['q' => 'Can I run WordPress?', 'a' => 'Yes. Your site runs on its own VPS, so you can install WordPress or any other CMS, with Plesk or cPanel if you want a control panel.'],
                ['q' => 'When do I need a load balancer?', 'a' => 'When one server is no longer enough, or when the site has to stay up if a server goes down. Run two servers behind a load balancer and it sends traffic only to the healthy ones.'],
                ['q' => 'Is HTTPS included?', 'a' => 'A load balancer terminates TLS for you and supports Let’s Encrypt certificates. On a single VPS you install a certificate yourself, as on any server.'],
                ['q' => 'Is my site backed up?', 'a' => 'Backups run automatically on a schedule, and you can take a snapshot in a few clicks before any big change.'],
            ],
        ],

        'video-streaming' => [
            'name' => 'Video Streaming Hosting',
            'mark' => 'live:origin',
            'type' => 'streaming',
            'icon' => 'clapperboard',
            'title' => 'Video Streaming Hosting',
            'meta' => 'Fast, reliable, low-cost video streaming hosting with low bandwidth pricing: 1,000 GB included per server, then $0.01 per GB.',
            'headline' => 'Fast, reliable, low-cost streaming video hosting.',
            'lead' => 'Build your streaming service quickly and scale it as it grows, with simple tools and low bandwidth pricing. You focus on the service; we look after the infrastructure.',
            'steps' => [
                ['title' => 'Run your origin', 'text' => 'Start origin and processing servers on Public Cloud, sized for your encoding and delivery.'],
                ['title' => 'Spread the viewers', 'text' => 'Put a load balancer in front so viewers are spread across healthy servers.'],
                ['title' => 'Scale for big moments', 'text' => 'Add servers for a live event and remove them afterwards. You pay only for the hours they ran.'],
            ],
            'highlight' => ['value' => '$0.01', 'label' => 'per GB after the 1,000 GB every server includes'],
            'built_with' => ['public-cloud', 'load-balancers'],
            'faq' => [
                ['q' => 'Can I add servers just for a live event?', 'a' => 'Yes. Add origin servers before the event and remove them afterwards. Servers are billed by the hour, so you pay only for the hours they ran.'],
                ['q' => 'How is bandwidth billed?', 'a' => 'Every server includes 1,000 GB of outbound transfer a month. Beyond that, transfer costs $0.01 per GB.'],
                ['q' => 'Do you include a CDN?', 'a' => 'Object Storage comes with a built-in CDN, so recordings and on-demand video can be served straight from it. Object Storage starts at $5/mo.'],
                ['q' => 'Which encoding software can I use?', 'a' => 'The software you already use. OBS, FFmpeg or your own encoder pushes the stream to your origin servers.'],
            ],
        ],

        'managed-services' => [
            'name' => 'Managed Services',
            'mark' => '24/7/365',
            'type' => 'managed',
            'icon' => 'life-buoy',
            'title' => 'Managed Services',
            'meta' => 'Leave server administration to LHYcloud: updates, monitoring, security, daily backups and a 24/7 team, with a 99.95% SLA.',
            'headline' => 'Leave your server administration to us.',
            'lead' => 'We provide the right infrastructure and run it for you: updates, monitoring, security and backups, handled by a team that is available around the clock.',
            'steps' => [
                ['title' => 'Tell us what you run', 'text' => 'We review your project and propose a setup that fits it.'],
                ['title' => 'We set it up', 'text' => 'Our team deploys the servers and moves your existing setup across, step by step.'],
                ['title' => 'We keep it running', 'text' => 'Updates, monitoring, backups and incident response, handled for you.'],
            ],
            'highlight' => ['value' => '15 min', 'label' => 'guaranteed response time for incidents, 24/7'],
            'services' => [
                ['icon' => 'refresh-cw', 'title' => 'Updates and patches', 'text' => 'We apply updates and security patches to your services.'],
                ['icon' => 'activity', 'title' => 'Monitoring and alerts', 'text' => 'System and software monitoring, with alerts handled and incidents responded to straight away.'],
                ['icon' => 'shield-check', 'title' => 'Security management', 'text' => 'Anti-DDoS, firewalls and security patches, around the clock.'],
                ['icon' => 'history', 'title' => 'Daily backups', 'text' => 'Your data is backed up every 24 hours, and restores are included.'],
                ['icon' => 'clipboard-check', 'title' => 'Change management', 'text' => 'Step-by-step support whenever your services change.'],
                ['icon' => 'phone-call', 'title' => '24/7 team', 'text' => 'Reach us by phone and email, 24 hours a day, every day of the year.'],
                ['icon' => 'receipt', 'title' => 'Cost control', 'text' => 'A single plan with no surprises on the bill.'],
                ['icon' => 'siren', 'title' => 'Incident handling', 'text' => 'Incidents are managed 24/7. Other requests are handled during working hours.'],
            ],
            'built_with' => ['vps', 'public-cloud', 'load-balancers'],
            'faq' => [
                ['q' => 'What does Managed Services cost?', 'a' => 'Your servers are billed at the usual LHYcloud prices. Management is a single plan with no surprises on the bill: tell our team what you run and they will price it for your setup.'],
                ['q' => 'Can you move my existing setup?', 'a' => 'Yes. Our team reviews what you run today, deploys the new servers and moves your setup across step by step.'],
                ['q' => 'How quickly do you respond?', 'a' => 'Incidents get a response within 15 minutes, 24 hours a day. Other requests are handled during working hours.'],
                ['q' => 'How do I reach the team?', 'a' => 'By phone and email, 24 hours a day, every day of the year.'],
            ],
        ],

    ],

];
