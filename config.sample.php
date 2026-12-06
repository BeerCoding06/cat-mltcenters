<?php
// Copy to config.php — `php bin/setup.php` does this and fills in the secrets.
return [
    'site_name'    => 'คัดมาเหมียว',
    'site_tagline' => 'รวมดีลอาหารแมว ทรายแมว และของใช้แมว ราคาดี พร้อมกราฟราคาย้อนหลังและบทความวิธีเลือกซื้อ',
    // Home page <title> after the site name — keep it short (Google shows about 60 characters).
    'home_title'   => 'ดีลอาหารแมว ทรายแมว ของใช้แมว ราคาดี',
    'home_heading' => 'ดีลของใช้แมววันนี้',
    'search_placeholder' => 'ค้นหา เช่น อาหารแมว, ทรายเต้าหู้, ขนมแมว',
    'logo_mark'    => '🐾',
    // Public URL without a trailing slash, e.g. https://example.com.
    // Leave empty to detect it from the request (fine for local development).
    'site_url'     => '',
    'timezone'     => 'Asia/Bangkok',
    'db_path'      => __DIR__ . '/data/app.sqlite',
    'per_page'     => 24,
    // List product pages in sitemap.xml. Off while they are thin (one price point, no description) so Google spends
    // its time on the articles; the pages stay reachable and indexable through links. Turn on once price history builds up.
    'sitemap_products' => false,

    // Affiliate links must point to one of these hosts (subdomains included).
    'allowed_affiliate_hosts' => ['lazada.co.th', 'shopee.co.th', 'shope.ee'],

    // Daily best sellers (bin/fetch-top-products.php). Keys = category shown on the site, values = search keyword.
    'daily_top' => [
        'count'           => 15,
        'hide_after_days' => 14,   // hide auto-fetched products that have not been seen for this long
        'min_price'       => 100,  // skip offers at or below this (baht); never lower than MIN_PRODUCT_PRICE
        'keywords'        => [
            'อาหารแมวเม็ด'          => 'อาหารแมวเม็ด',
            'อาหารแมวเปียก'         => 'อาหารแมวเปียก',
            'ทรายแมว'               => 'ทรายแมว',
            'ขนมแมว'                => 'ขนมแมว',
            'คอนโดแมว & ของเล่น'    => 'ของเล่นแมว',
            'อุปกรณ์แมว'            => 'อุปกรณ์แมว',
        ],
    ],

    // Shopee Affiliate Open API — from your Shopee Affiliate account once approved. Keep the secret private.
    'shopee_api' => [
        'app_id'   => '',
        'secret'   => '',
        'endpoint' => 'https://open-api.affiliate.shopee.co.th/graphql',
    ],

    // Facebook Page auto-posting (bin/post-facebook.php): every article that goes live is shared on the Page once.
    // The token is a long-lived Page access token with pages_manage_posts — keep it out of git and chat.
    // Price-drop alerts by email (inc/alerts.php), sent through Resend (resend.com). The form on product pages
    // stays hidden until both are set; `from` must be on a domain verified in Resend, e.g. 'คัดมาเหมียว <deals@mltcenters.com>'.
    // Shown on /privacy as the address for data requests; leave empty to point people to the Facebook Page instead.
    'contact_email' => '',

    'mail' => [
        'resend_key' => '',
        'from'       => '',
    ],

    // Pins each article with a cover to a Pinterest board (bin/post-pinterest.php). Needs an app at developers.pinterest.com
    // with pins:write access. Set app_id and app_secret, then connect the account and pick the board in admin › Pinterest
    // (kept in data/pinterest.json); refresh_token and board_id here are only needed to skip that page.
    'pinterest' => [
        'app_id'        => '',
        'app_secret'    => '',
        'refresh_token' => '',
        'board_id'      => '',
        'api_url'       => 'https://api.pinterest.com/v5',
        'gap_minutes'   => 120,   // at most one pin per this many minutes, so the backlog goes out slowly
    ],

    'facebook' => [
        'page_token' => '',
        'graph_url'  => 'https://graph.facebook.com/v21.0',
        'max_age_hours' => 24,   // only articles published within this window are posted (no backlog flood)
        'per_run'       => 1,    // at most this many posts per run (every 10 minutes)
    ],

    // Cat news (bin/fetch-news.php): RSS feeds; only headlines mentioning a keyword are kept, shown as links to the source.
    'news_feeds' => [
        ['name' => 'มติชน',           'url' => 'https://www.matichon.co.th/tag/%E0%B9%81%E0%B8%A1%E0%B8%A7/feed'],
        ['name' => 'ประชาชาติธุรกิจ',  'url' => 'https://www.prachachat.net/tag/%E0%B9%81%E0%B8%A1%E0%B8%A7/feed'],
        ['name' => 'MarketingOops',   'url' => 'https://www.marketingoops.com/tag/%E0%B9%81%E0%B8%A1%E0%B8%A7/feed/'],
    ],
    'news_keywords'  => ['แมว'],
    // Headlines containing any of these are skipped (keeps the news section in tune with a cheerful shopping site).
    'news_exclude'   => ['เชือด', 'ฆ่า', 'ทารุณ', 'ลักแมว', 'วางยา', 'ตาย', 'เลือด'],
    'news_keep_days' => 365,

    // Optional: TheCatAPI key (free sign-up at thecatapi.com) adds breed traits such as energy and shedding.
    'thecatapi_key' => '',

    // Set by bin/setup.php — do not edit by hand.
    'admin_password_hash' => '',
    'click_salt'          => '',
];
