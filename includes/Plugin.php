<?php

declare(strict_types=1);

namespace ContentPortal;

use ContentPortal\Domain\MarketingConfig;
use ContentPortal\Domain\SchemaBuilder;
use ContentPortal\Rest\ResourceController;
use ContentPortal\Shortcode\PortalShortcode;

final class Plugin
{
    public const POST_TYPE = 'portal_resource';
    public const TAXONOMY = 'portal_topic';
    private const SCRIPT_HANDLE = 'content-portal-client';

    public static function boot(): void
    {
        add_action('init', [self::class, 'registerContentType']);
        add_action('rest_api_init', [ResourceController::class, 'registerRoutes']);
        add_action('wp_enqueue_scripts', [self::class, 'enqueueAssets']);
        add_action('wp_head', [self::class, 'printTrackingBootstrap'], 1);
        add_action('wp_head', [self::class, 'printStructuredData']);
        add_filter('script_loader_tag', [self::class, 'markClientAsModule'], 10, 3);
        add_shortcode('content_portal', [PortalShortcode::class, 'render']);
    }

    public static function registerContentType(): void
    {
        register_post_type(self::POST_TYPE, [
            'labels' => [
                'name' => 'Portal resources',
                'singular_name' => 'Portal resource',
                'add_new_item' => 'Add portal resource',
                'edit_item' => 'Edit portal resource',
            ],
            'public' => true,
            'show_in_rest' => true,
            'has_archive' => false,
            'menu_icon' => 'dashicons-index-card',
            'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'],
            'rewrite' => ['slug' => 'resources'],
        ]);

        register_taxonomy(self::TAXONOMY, [self::POST_TYPE], [
            'labels' => [
                'name' => 'Portal topics',
                'singular_name' => 'Portal topic',
            ],
            'public' => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'rewrite' => ['slug' => 'resource-topic'],
        ]);

        self::registerMetadata();
    }

    public static function enqueueAssets(): void
    {
        if (!self::pageContainsPortal()) {
            return;
        }

        wp_enqueue_style(
            'content-portal-style',
            CONTENT_PORTAL_URL . 'assets/portal.css',
            [],
            CONTENT_PORTAL_VERSION
        );
        wp_enqueue_script(
            self::SCRIPT_HANDLE,
            CONTENT_PORTAL_URL . 'assets/portal.js',
            [],
            CONTENT_PORTAL_VERSION,
            true
        );
    }

    public static function markClientAsModule(string $tag, string $handle, string $src): string
    {
        if ($handle !== self::SCRIPT_HANDLE) {
            return $tag;
        }

        return sprintf('<script type="module" src="%s"></script>', esc_url($src));
    }

    public static function printStructuredData(): void
    {
        if (!self::pageContainsPortal()) {
            return;
        }

        $schema = SchemaBuilder::collectionPage(
            (string) get_permalink(),
            (string) get_the_title(),
            (string) get_the_excerpt()
        );

        printf(
            '<script type="application/ld+json">%s</script>',
            wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );
    }

    public static function printTrackingBootstrap(): void
    {
        if (!self::pageContainsPortal()) {
            return;
        }

        $configuredId = defined('CONTENT_PORTAL_GTM_ID')
            ? (string) constant('CONTENT_PORTAL_GTM_ID')
            : '';
        $gtmId = MarketingConfig::gtmId(
            (string) apply_filters('content_portal_gtm_id', $configuredId)
        );

        if ($gtmId === '') {
            return;
        }

        $encodedId = wp_json_encode($gtmId);
        $scriptUrl = esc_url(
            'https://www.googletagmanager.com/gtm.js?id=' . rawurlencode($gtmId)
        );

        printf(
            '<script>window.dataLayer=window.dataLayer||[];window.dataLayer.push({' .
            "'gtm.start':Date.now(),event:'gtm.js'});" .
            'var s=document.createElement(\'script\');s.async=true;s.src=\'%s\';' .
            'document.head.appendChild(s);window.contentPortalGtmId=%s;</script>',
            $scriptUrl,
            $encodedId
        );
    }

    private static function registerMetadata(): void
    {
        $fields = [
            'mw_portal_summary' => 'sanitize_text_field',
            'mw_portal_url' => 'esc_url_raw',
            'mw_portal_label' => 'sanitize_text_field',
        ];

        foreach ($fields as $key => $sanitizer) {
            register_post_meta(self::POST_TYPE, $key, [
                'single' => true,
                'type' => 'string',
                'show_in_rest' => true,
                'sanitize_callback' => $sanitizer,
                'auth_callback' => static fn (): bool => current_user_can('edit_posts'),
            ]);
        }
    }

    private static function pageContainsPortal(): bool
    {
        global $post;

        return $post instanceof \WP_Post
            && has_shortcode((string) $post->post_content, 'content_portal');
    }
}
