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

    'pricing_url' => 'https://lhycloud.com/pricing/pricing.html',

    'support_url' => 'https://lhycloud.com/support/',

    'blog_url' => 'https://blog.lhycloud.com',

    'community_url' => 'https://community.lhycloud.com',

    'products' => [

        [
            'name' => 'Virtual Private Servers',
            'type' => 'vps',
            'icon' => 'server',
            'description' => 'Scalable virtual servers with full administrative control and flexible resources.',
            'short' => 'Dedicated resources with full root access.',
            'url' => 'https://lhycloud.com/products/vps.html',
            'price' => null,
        ],

        [
            'name' => 'Public Cloud',
            'type' => 'cloud',
            'icon' => 'cloud',
            'description' => 'On-demand cloud resources with flexible deployments and usage-based billing.',
            'short' => 'On-demand compute with usage-based billing.',
            'url' => 'https://lhycloud.com/products/public-cloud.html',
            'price' => null,
        ],

        [
            'name' => 'Load Balancers',
            'type' => 'network',
            'icon' => 'network',
            'description' => 'Distribute traffic across servers and improve application availability.',
            'short' => 'Spread traffic and keep applications available.',
            'url' => 'https://lhycloud.com/products/load-balancer.html',
            'price' => null,
        ],

    ],

    'solutions' => [

        [
            'name' => 'Web Hosting',
            'icon' => 'globe',
            'description' => 'Reliable hosting for websites and web applications.',
            'url' => 'https://host.cloudmate.in/',
        ],

        [
            'name' => 'Video Streaming Hosting',
            'icon' => 'clapperboard',
            'description' => 'Infrastructure for media delivery and live streaming.',
            'url' => 'https://lhycloud.com/solutions/video-streaming.html',
        ],

        [
            'name' => 'Managed Services',
            'icon' => 'life-buoy',
            'description' => 'Let our team operate and maintain your infrastructure.',
            'url' => 'https://lhycloud.com/solutions/managed-services.html',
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
        ['id' => 'in', 'label' => 'India', 'rate' => 18],
        ['id' => 'other', 'label' => 'Others', 'rate' => 0],
    ],

    'statistics' => [

        [
            'value' => '4',
            'label' => 'Globally distributed data centres',
        ],

        [
            'value' => '7',
            'label' => 'Countries our customers build in',
        ],

        [
            'value' => '2,300',
            'label' => 'Customers building with LHYcloud',
        ],

        [
            'value' => '99.95%',
            'label' => 'Uptime SLA',
        ],

    ],

];
