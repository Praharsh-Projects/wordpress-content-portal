<?php
/**
 * Plugin Name: WordPress Content Portal
 * Description: Searchable, topic-filtered resource portal backed by a custom post type and REST API.
 * Version: 1.1.0
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * License: MIT
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('CONTENT_PORTAL_VERSION', '1.1.0');
define('CONTENT_PORTAL_FILE', __FILE__);
define('CONTENT_PORTAL_DIR', plugin_dir_path(__FILE__));
define('CONTENT_PORTAL_URL', plugin_dir_url(__FILE__));

require_once CONTENT_PORTAL_DIR . 'includes/Domain/ResourceFilter.php';
require_once CONTENT_PORTAL_DIR . 'includes/Domain/SchemaBuilder.php';
require_once CONTENT_PORTAL_DIR . 'includes/Domain/MarketingConfig.php';
require_once CONTENT_PORTAL_DIR . 'includes/Rest/ResourceController.php';
require_once CONTENT_PORTAL_DIR . 'includes/Shortcode/PortalShortcode.php';
require_once CONTENT_PORTAL_DIR . 'includes/Plugin.php';

add_action('plugins_loaded', [ContentPortal\Plugin::class, 'boot']);
