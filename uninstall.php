<?php
/**
 * Uninstall file for Medium Blocks plugin
 */

// Prevent direct access
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete plugin options
delete_option('medium_blocks_options');

// Delete post meta data
global $wpdb;
$wpdb->delete(
    $wpdb->postmeta,
    array('meta_key' => '_has_medium_blocks'),
    array('%s')
);

// Clear any cached data
wp_cache_flush();