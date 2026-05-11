<?php
/**
 * VPNShield Theme functions.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup.
 */
function vpnshield_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'vpnshield'),
    ]);
}
add_action('after_setup_theme', 'vpnshield_theme_setup');

/**
 * Remove default WordPress block/editor front-end styles.
 */
function vpnshield_dequeue_wp_styles()
{
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
}
add_action('wp_enqueue_scripts', 'vpnshield_dequeue_wp_styles', 100);

/**
 * Hide admin bar on front-end.
 */
add_filter('show_admin_bar', '__return_false');

/**
 * Inline theme CSS only.
 */
function vpnshield_inline_styles()
{
    ?>
    <style id="vpnshield-inline-styles">
        :root {
            --bg: #0a0e1a;
            --panel: #11172a;
            --panel-2: #161d33;
            --text: #e6ecff;
            --muted: #a6b2d3;
            --accent: #4f8cff;
            --accent-2: #38d39f;
            --border: #24304d;
            --warning: #ffcb47;
            --danger: #ff6b6b;
            --radius: 14px;
            --shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: var(--bg);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .site-wrap {
            width: min(1150px, 92vw);
            margin: 0 auto;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(10, 14, 26, 0.86);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 14px 0;
        }

        .brand {
            font-weight: 800;
            letter-spacing: 0.4px;
            font-size: 1.25rem;
            color: #ffffff;
        }

        .hero {
            padding: 72px 0 40px;
            text-align: center;
        }

        .hero h1 {
            margin: 0 0 14px;
            font-size: clamp(2rem, 5vw, 3.2rem);
            line-height: 1.15;
        }

        .hero p {
            margin: 0 auto 28px;
            max-width: 700px;
            color: var(--muted);
            font-size: 1.05rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 999px;
            padding: 13px 22px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .18s ease, opacity .2s ease, box-shadow .2s ease;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--accent), #7a62ff);
            box-shadow: 0 10px 22px rgba(79, 140, 255, .35);
        }

        .section-title {
            margin: 10px 0 18px;
            font-size: clamp(1.45rem, 3vw, 2rem);
        }

        .vpn-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 56px;
        }

        .vpn-card {
            background: linear-gradient(160deg, var(--panel), var(--panel-2));
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
        }

        .vpn-name {
            font-size: 1.08rem;
            font-weight: 800;
            margin: 0;
        }

        .rating {
            color: var(--warning);
            margin: 6px 0;
            letter-spacing: .6px;
        }

        .price {
            margin: 0 0 12px;
            color: var(--accent-2);
            font-weight: 700;
        }

        .features {
            margin: 0 0 16px 0;
            padding-left: 18px;
            color: var(--muted);
            font-size: .95rem;
            flex-grow: 1;
        }

        .features li { margin-bottom: 6px; }

        .btn-deal {
            width: 100%;
            background: #1d263f;
            border: 1px solid #3a4a74;
            color: #fff;
        }

        .btn-deal:hover { background: #253257; }

        .table-wrap {
            overflow-x: auto;
            margin-bottom: 56px;
            border-radius: var(--radius);
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
            background: var(--panel);
        }

        th, td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
        }

        th {
            background: #0f1527;
            color: #d9e5ff;
            font-size: .95rem;
        }

        td { color: var(--muted); }

        .faq {
            margin-bottom: 56px;
        }

        .faq-item {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--panel);
            margin-bottom: 10px;
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            text-align: left;
            padding: 14px 16px;
            background: transparent;
            color: #fff;
            border: 0;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            padding: 0 16px;
            color: var(--muted);
            transition: max-height .25s ease, padding .25s ease;
        }

        .faq-item.active .faq-answer {
            max-height: 220px;
            padding: 0 16px 14px;
        }

        .site-footer {
            border-top: 1px solid var(--border);
            padding: 24px 0 30px;
            color: var(--muted);
            text-align: center;
            font-size: .95rem;
        }

        @media (max-width: 1120px) {
            .vpn-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 760px) {
            .header-inner { flex-direction: column; align-items: flex-start; }
            .hero { padding-top: 48px; }
            .vpn-grid { grid-template-columns: 1fr; }
        }
    </style>
    <?php
}
add_action('wp_head', 'vpnshield_inline_styles', 100);

/**
 * Inline JS for FAQ accordion.
 */
function vpnshield_inline_scripts()
{
    ?>
    <script id="vpnshield-inline-scripts">
        document.addEventListener('DOMContentLoaded', function () {
            var toggles = document.querySelectorAll('.faq-question');

            toggles.forEach(function (toggle) {
                toggle.addEventListener('click', function () {
                    var parent = this.closest('.faq-item');
                    var isActive = parent.classList.contains('active');

                    document.querySelectorAll('.faq-item').forEach(function (item) {
                        item.classList.remove('active');
                    });

                    if (!isActive) {
                        parent.classList.add('active');
                    }
                });
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'vpnshield_inline_scripts', 100);
