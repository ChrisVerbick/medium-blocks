<?php
/**
 * Performance optimization class for Medium Blocks plugin
 *
 * @since 1.1.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class MediumBlocksPerformance {

    /**
     * Cache group for Medium Blocks
     */
    const CACHE_GROUP = 'medium_blocks';

    /**
     * Cache expiration time (1 hour)
     */
    const CACHE_EXPIRATION = 3600;

    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'optimize_scripts'));
        add_action('wp_head', array($this, 'add_performance_hints'));
    }

    /**
     * Initialize performance optimizations
     *
     * @since 1.1.0
     */
    public function init() {
        // Enable object caching if available
        if (function_exists('wp_cache_get')) {
            add_filter('medium_blocks_get_options', array($this, 'cache_options'));
            add_filter('medium_blocks_has_blocks', array($this, 'cache_block_detection'));
        }

        // Optimize database queries
        add_action('pre_get_posts', array($this, 'optimize_queries'));

        // Lazy load images
        add_filter('wp_get_attachment_image_attributes', array($this, 'add_lazy_loading'));
    }

    /**
     * Cache plugin options
     *
     * @since 1.1.0
     * @param array $options Plugin options
     * @return array Cached options
     */
    public function cache_options($options) {
        $cache_key = 'medium_blocks_options';
        $cached_options = wp_cache_get($cache_key, self::CACHE_GROUP);

        if (false === $cached_options) {
            $cached_options = get_option('medium_blocks_options', array());
            wp_cache_set($cache_key, $cached_options, self::CACHE_GROUP, self::CACHE_EXPIRATION);
        }

        return $cached_options;
    }

    /**
     * Cache block detection results
     *
     * @since 1.1.0
     * @param bool $has_blocks Whether post has Medium blocks
     * @return bool Cached result
     */
    public function cache_block_detection($has_blocks) {
        global $post;

        if (!$post) {
            return $has_blocks;
        }

        $cache_key = 'medium_blocks_' . $post->ID;
        $cached_result = wp_cache_get($cache_key, self::CACHE_GROUP);

        if (false === $cached_result) {
            $cached_result = strpos($post->post_content, 'wp:medium-blocks/') !== false;
            wp_cache_set($cache_key, $cached_result, self::CACHE_GROUP, self::CACHE_EXPIRATION);
        }

        return $cached_result;
    }

    /**
     * Optimize database queries
     *
     * @since 1.1.0
     * @param WP_Query $query WordPress query object
     */
    public function optimize_queries($query) {
        if (is_admin() || !$query->is_main_query()) {
            return;
        }

        // Only optimize single post queries
        if ($query->is_singular('post')) {
            // Preload related data
            add_action('wp', array($this, 'preload_post_data'));
        }
    }

    /**
     * Preload post data for better performance
     *
     * @since 1.1.0
     */
    public function preload_post_data() {
        global $post;

        if (!$post) {
            return;
        }

        // Preload post meta
        wp_cache_set('post_meta_' . $post->ID, get_post_meta($post->ID), 'posts', self::CACHE_EXPIRATION);

        // Preload author data
        if ($post->post_author) {
            wp_cache_set('author_' . $post->post_author, get_userdata($post->post_author), 'users', self::CACHE_EXPIRATION);
        }
    }

    /**
     * Optimize script loading
     *
     * @since 1.1.0
     */
    public function optimize_scripts() {
        // Add script optimization hints
        add_filter('script_loader_tag', array($this, 'optimize_script_tags'), 10, 2);

        // Defer non-critical scripts
        add_filter('wp_enqueue_scripts', array($this, 'defer_scripts'));
    }

    /**
     * Optimize script tags with modern attributes
     *
     * @since 1.1.0
     * @param string $tag Script tag
     * @param string $handle Script handle
     * @return string Optimized script tag
     */
    public function optimize_script_tags($tag, $handle) {
        // Add defer to non-critical scripts
        $defer_scripts = array(
            'medium-blocks-editor',
            'medium-blocks-disable-core'
        );

        if (in_array($handle, $defer_scripts)) {
            $tag = str_replace('<script ', '<script defer ', $tag);
        }

        // Add preload hints for critical scripts
        $preload_scripts = array(
            'medium-blocks-frontend'
        );

        if (in_array($handle, $preload_scripts)) {
            $tag = str_replace('<script ', '<script rel="preload" as="script" ', $tag);
        }

        return $tag;
    }

    /**
     * Defer non-critical scripts
     *
     * @since 1.1.0
     */
    public function defer_scripts() {
        // Only defer on frontend
        if (is_admin()) {
            return;
        }

        // Add async loading for non-critical scripts
        add_filter('script_loader_tag', function($tag, $handle) {
            if (strpos($handle, 'medium-blocks') !== false && strpos($handle, 'frontend') === false) {
                return str_replace('<script ', '<script async ', $tag);
            }
            return $tag;
        }, 10, 2);
    }

    /**
     * Add lazy loading to images
     *
     * @since 1.1.0
     * @param array $attributes Image attributes
     * @return array Modified attributes
     */
    public function add_lazy_loading($attributes) {
        // Only add lazy loading to Medium block images
        if (isset($attributes['class']) && strpos($attributes['class'], 'wp-block-medium-blocks') !== false) {
            $attributes['loading'] = 'lazy';
            $attributes['decoding'] = 'async';
        }

        return $attributes;
    }

    /**
     * Add performance hints to head
     *
     * @since 1.1.0
     */
    public function add_performance_hints() {
        if (!is_singular('post')) {
            return;
        }

        // Add resource hints
        echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">' . "\n";
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";

        // Add preload hints for critical resources
        echo '<link rel="preload" href="' . MEDIUM_BLOCKS_PLUGIN_URL . 'assets/css/frontend.css" as="style">' . "\n";

        // Add performance meta tags
        echo '<meta name="medium-blocks-version" content="' . MEDIUM_BLOCKS_VERSION . '">' . "\n";
    }

    /**
     * Clear all caches
     *
     * @since 1.1.0
     */
    public function clear_caches() {
        if (function_exists('wp_cache_flush_group')) {
            wp_cache_flush_group(self::CACHE_GROUP);
        }

        // Clear transients
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_medium_blocks_%'");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_medium_blocks_%'");
    }

    /**
     * Get performance metrics
     *
     * @since 1.1.0
     * @return array Performance metrics
     */
    public function get_performance_metrics() {
        $metrics = array(
            'cache_hits' => wp_cache_get('medium_blocks_cache_hits', self::CACHE_GROUP) ?: 0,
            'cache_misses' => wp_cache_get('medium_blocks_cache_misses', self::CACHE_GROUP) ?: 0,
            'queries_saved' => wp_cache_get('medium_blocks_queries_saved', self::CACHE_GROUP) ?: 0,
            'load_time' => wp_cache_get('medium_blocks_load_time', self::CACHE_GROUP) ?: 0
        );

        return $metrics;
    }

    /**
     * Track performance metrics
     *
     * @since 1.1.0
     * @param string $metric Metric name
     * @param mixed $value Metric value
     */
    public function track_metric($metric, $value) {
        $current = wp_cache_get('medium_blocks_' . $metric, self::CACHE_GROUP) ?: 0;
        wp_cache_set('medium_blocks_' . $metric, $current + $value, self::CACHE_GROUP, self::CACHE_EXPIRATION);
    }
}

