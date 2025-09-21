<?php
/**
 * Plugin Name: Medium Blocks
 * Plugin URI: https://github.com/yourusername/medium-blocks
 * Description: A collection of WordPress blocks that replicate the structure and style of Medium publishing platform with clean typography and elegant layouts.
 * Version: 1.2.0
 * Author: Chris Verbick
 * Author URI: https://chrisverbick.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: medium-blocks
 * Domain Path: /languages
 * Requires at least: 5.8
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * Network: false
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('MEDIUM_BLOCKS_VERSION', '1.2.0');
define('MEDIUM_BLOCKS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MEDIUM_BLOCKS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MEDIUM_BLOCKS_PLUGIN_FILE', __FILE__);
define('MEDIUM_BLOCKS_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Load autoloader
require_once MEDIUM_BLOCKS_PLUGIN_DIR . 'includes/class-medium-blocks-autoloader.php';
MediumBlocksAutoloader::register();

// Publication Style Manager removed - replaced with native WordPress block patterns

/**
 * Main Medium Blocks class
 *
 * @since 1.0.0
 */
class MediumBlocks {

    /**
     * Cached options
     */
    private $options = null;

    /**
     * Settings instance
     */
    private $settings;

    /**
     * Renderer instance
     */
    private $renderer;

    /**
     * Performance instance
     */
    private $performance;

    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('enqueue_block_editor_assets', array($this, 'enqueue_block_editor_assets'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('enqueue_block_assets', array($this, 'enqueue_block_assets'));
        add_action('wp_head', array($this, 'add_medium_page_styles'));
        add_filter('body_class', array($this, 'add_medium_body_class'));

        // Apply settings
        add_action('enqueue_block_editor_assets', array($this, 'disable_core_blocks'), 100);
        add_filter('the_content', array($this, 'modify_post_content'), 20);
        add_filter('comments_open', array($this, 'maybe_disable_comments'), 10, 2);

        // Clear post meta cache when posts are updated
        add_action('save_post', array($this, 'clear_post_meta_cache'));

        // Publication Style Manager removed - using native WordPress block patterns instead

        // Initialize components
        $this->renderer = new MediumBlocksRenderer();
        $this->performance = new MediumBlocksPerformance();
    }

    /**
     * Initialize the plugin
     */
    public function init() {
        // Load text domain
        load_plugin_textdomain('medium-blocks', false, dirname(plugin_basename(__FILE__)) . '/languages');

        // Register blocks
        $this->register_blocks();

        // Register render callbacks for JavaScript blocks
        $this->register_js_block_render_callbacks();

        // Register block patterns and categories at higher priority
        add_action('init', array($this, 'register_block_pattern_categories'), 15);
        add_action('init', array($this, 'register_block_patterns'), 20);

        // Debug: Check if blocks are registered
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('Medium Blocks: Plugin initialized and blocks registered');
        }
    }

    /**
     * Register all blocks
     *
     * @since 1.0.0
     */
    private function register_blocks() {
        // Only register blocks that have actual block.json files
        // JavaScript-registered blocks: highlight-text, large-quote, rich-text
        // Server-registered blocks: clap-counter (and others when they exist)
        $blocks = array(
            'clap-counter' => 'render_clap_counter_block'
        );

        foreach ($blocks as $block_name => $render_method) {
            $block_path = MEDIUM_BLOCKS_PLUGIN_DIR . 'blocks/' . $block_name;
            if (file_exists($block_path . '/block.json')) {
                $result = register_block_type($block_path, array(
                    'render_callback' => array($this->renderer, $render_method)
                ));

                // Debug: Log registration result
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    if ($result) {
                        error_log("Medium Blocks: Successfully registered {$block_name}");
                    } else {
                        error_log("Medium Blocks: Failed to register {$block_name}");
                    }
                }
            } else {
                // Log missing block files for debugging
                error_log("Medium Blocks: Missing block.json for {$block_name}");
            }
        }
    }

    /**
     * Register render callbacks for JavaScript-registered blocks
     *
     * @since 1.2.0
     */
    private function register_js_block_render_callbacks() {
        // Hook into blocks_loaded to register render callbacks
        add_action('init', function() {
            // Register render callbacks for JavaScript blocks
            $js_blocks = array(
                'medium-blocks/highlight-text' => 'render_highlight_text_block',
                'medium-blocks/large-quote' => 'render_large_quote_block',
                'medium-blocks/rich-text' => 'render_rich_text_block'
            );

            foreach ($js_blocks as $block_name => $render_method) {
                // Use WordPress's render callback registration
                add_filter('render_block', function($block_content, $block) use ($block_name, $render_method) {
                    if ($block['blockName'] === $block_name) {
                        if (method_exists($this->renderer, $render_method)) {
                            return $this->renderer->$render_method($block['attrs']);
                        }
                    }
                    return $block_content;
                }, 10, 2);
            }
        }, 15); // Run after block registration
    }

    /**
     * Register block patterns for article layouts
     */
    public function register_block_patterns() {
        // Professional Article Pattern
        register_block_pattern(
            'medium-blocks/article-starter',
            array(
                'title'       => __('Article Post', 'medium-blocks'),
                'description' => __('Professional article layout with Medium-style typography and highlighting', 'medium-blocks'),
                'categories'  => array('text', 'medium-patterns'),
                'keywords'    => array('article', 'medium', 'professional', 'story'),
                'content'     => '<!-- wp:medium-blocks/story-header {"title":"Your Article Title","subtitle":"A compelling subtitle that draws readers in"} /-->

<!-- wp:paragraph -->
<p>Begin with a strong opening paragraph that captures attention and clearly states what readers will learn from this article.</p>
<!-- /wp:paragraph -->

<!-- wp:medium-blocks/highlight-text {"content":"Key insight: Use highlights to emphasize important points that help readers scan your content effectively."} /-->

<!-- wp:paragraph -->
<p>Continue developing your main argument with supporting evidence, examples, and detailed analysis that provides real value to your readers.</p>
<!-- /wp:paragraph -->

<!-- wp:medium-blocks/large-quote {"content":"A powerful quote that reinforces your message and provides authority to your argument","citation":"— Thought Leader","size":"large"} /-->

<!-- wp:paragraph -->
<p>Build on the quote with additional context and analysis that deepens the reader\'s understanding of the topic.</p>
<!-- /wp:paragraph -->

<!-- wp:medium-blocks/highlight-text {"content":"Actionable takeaway: Provide specific steps readers can implement immediately after reading."} /-->

<!-- wp:paragraph -->
<p>Conclude with a summary of key points and a clear call-to-action that encourages engagement.</p>
<!-- /wp:paragraph -->',
            )
        );

        // Quick Article Pattern
        register_block_pattern(
            'medium-blocks/quick-article',
            array(
                'title'       => __('Quick Article', 'medium-blocks'),
                'description' => __('Streamlined article format for shorter content and quick reads', 'medium-blocks'),
                'categories'  => array('text', 'medium-patterns'),
                'keywords'    => array('quick', 'short', 'brief', 'summary'),
                'content'     => '<!-- wp:heading {"level":1} -->
<h1>Your Article Title</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Start with a compelling hook that immediately captures attention and states your main point.</p>
<!-- /wp:paragraph -->

<!-- wp:medium-blocks/highlight-text {"content":"The key insight: Your main takeaway in one clear, actionable sentence."} /-->

<!-- wp:medium-blocks/large-quote {"content":"A supporting quote that adds credibility","citation":"— Expert","size":"medium"} /-->

<!-- wp:paragraph -->
<p>Wrap up with next steps and encourage readers to take action.</p>
<!-- /wp:paragraph -->',
            )
        );

        // Story-driven Article Pattern
        register_block_pattern(
            'medium-blocks/story-article',
            array(
                'title'       => __('Story Article', 'medium-blocks'),
                'description' => __('Narrative-driven article with rich media and engaging storytelling elements', 'medium-blocks'),
                'categories'  => array('text', 'medium-patterns'),
                'keywords'    => array('story', 'narrative', 'experience', 'personal'),
                'content'     => '<!-- wp:medium-blocks/story-header {"title":"Your Story Title","subtitle":"A personal journey that teaches valuable lessons"} /-->

<!-- wp:paragraph -->
<p>Set the scene with vivid details that put readers right into the moment when your story begins.</p>
<!-- /wp:paragraph -->

<!-- wp:medium-blocks/large-quote {"content":"The moment that changed everything...","size":"xl"} /-->

<!-- wp:paragraph -->
<p>Continue the narrative with the challenges you faced and how you overcame them.</p>
<!-- /wp:paragraph -->

<!-- wp:medium-blocks/highlight-text {"content":"Lesson learned: What this experience taught you that others can apply."} /-->

<!-- wp:paragraph -->
<p>Conclude by connecting your personal story to universal truths that benefit all readers.</p>
<!-- /wp:paragraph -->

<!-- wp:medium-blocks/clap-counter /-->',
            )
        );

        // Mixed Content Pattern
        register_block_pattern(
            'medium-blocks/mixed-content',
            array(
                'title'       => __('Mixed Content Layout', 'medium-blocks'),
                'description' => __('Flexible layout combining Medium blocks with standard WordPress content', 'medium-blocks'),
                'categories'  => array('text', 'medium-patterns'),
                'keywords'    => array('mixed', 'flexible', 'hybrid', 'standard'),
                'content'     => '<!-- wp:heading {"level":1} -->
<h1>Your Content Title</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Start with standard WordPress content that works everywhere and provides a solid foundation.</p>
<!-- /wp:paragraph -->

<!-- wp:medium-blocks/rich-text {"content":"Add Medium-style rich text for enhanced typography and better reading experience."} /-->

<!-- wp:core/list -->
<ul><li>Standard WordPress list item</li><li>Another list item</li><li>Third list item</li></ul>
<!-- /wp:core/list -->

<!-- wp:medium-blocks/highlight-text {"content":"Use Medium highlights strategically for key insights."} /-->

<!-- wp:core/image -->
<figure class="wp-block-image"><img alt=""/><figcaption>Standard WordPress image with caption</figcaption></figure>
<!-- /wp:core/image -->

<!-- wp:paragraph -->
<p>This flexible approach lets you mix and match based on your content needs.</p>
<!-- /wp:paragraph -->',
            )
        );
    }

    /**
     * Register block pattern categories
     */
    public function register_block_pattern_categories() {
        register_block_pattern_category(
            'medium-patterns',
            array(
                'label' => __('📰 Article Patterns', 'medium-blocks'),
            )
        );
    }

    /**
     * Enqueue block editor assets
     */
    public function enqueue_block_editor_assets() {
        wp_enqueue_script(
            'medium-blocks-editor',
            MEDIUM_BLOCKS_PLUGIN_URL . 'assets/js/editor.js',
            array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-dom-ready'),
            MEDIUM_BLOCKS_VERSION
        );

        wp_enqueue_style(
            'medium-blocks-editor',
            MEDIUM_BLOCKS_PLUGIN_URL . 'assets/css/editor.css',
            array('wp-edit-blocks'),
            MEDIUM_BLOCKS_VERSION
        );
    }

    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'medium-blocks-frontend',
            MEDIUM_BLOCKS_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            MEDIUM_BLOCKS_VERSION
        );

        // Add Medium fonts
        wp_enqueue_style(
            'medium-blocks-fonts',
            'https://fonts.googleapis.com/css2?family=Charter:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@400;500;600&display=swap',
            array(),
            MEDIUM_BLOCKS_VERSION
        );
    }

    /**
     * Enqueue block assets (both editor and frontend)
     */
    public function enqueue_block_assets() {
        wp_enqueue_style(
            'medium-blocks-common',
            MEDIUM_BLOCKS_PLUGIN_URL . 'assets/css/common.css',
            array(),
            MEDIUM_BLOCKS_VERSION
        );
    }

    /**
     * Add Medium page styles to head
     */
    public function add_medium_page_styles() {
        $options = $this->get_options();
        $apply_to_all = isset($options['apply_to_all_posts']) && $options['apply_to_all_posts'];

        // Check with Publication Style Manager if available
        $should_apply = $apply_to_all;
        if (isset($this->style_manager)) {
            $should_apply = $apply_to_all || $this->style_manager->should_apply_medium_style() ||
                           ($this->has_medium_blocks() && $this->style_manager->get_post_style() === 'default');
        } else {
            $should_apply = $apply_to_all || $this->has_medium_blocks();
        }

        if (is_singular('post') && $should_apply) {
            // Enqueue dynamic CSS file with query string for cache busting
            $css_url = MEDIUM_BLOCKS_PLUGIN_URL . 'assets/css/dynamic-styles.php';
            $version = MEDIUM_BLOCKS_VERSION . '-' . md5(serialize($options));

            wp_enqueue_style(
                'medium-blocks-dynamic',
                $css_url,
                array(),
                $version
            );
        }
    }

    /**
     * Add body class for Medium layout
     */
    public function add_medium_body_class($classes) {
        $options = $this->get_options();
        $apply_to_all = isset($options['apply_to_all_posts']) && $options['apply_to_all_posts'];

        if (is_singular('post') && ($apply_to_all || $this->has_medium_blocks())) {
            $classes[] = 'medium-layout';
        }
        return $classes;
    }

    /**
     * Check if post has Medium blocks
     */
    private function has_medium_blocks() {
        global $post;
        if (!$post) return false;

        // Check if meta exists first for performance
        $has_blocks = get_post_meta($post->ID, '_has_medium_blocks', true);
        if ($has_blocks !== '') {
            return (bool) $has_blocks;
        }

        // Fallback to content search and cache result
        $has_blocks = strpos($post->post_content, 'wp:medium-blocks/') !== false;
        update_post_meta($post->ID, '_has_medium_blocks', $has_blocks ? 1 : 0);

        return $has_blocks;
    }

    /**
     * Get cached options
     */
    private function get_options() {
        if ($this->options === null) {
            $this->options = get_option('medium_blocks_options', array());
        }
        return $this->options;
    }

    /**
     * Clear options cache
     */
    private function clear_options_cache() {
        $this->options = null;
    }

    /**
     * Clear post meta cache when post is saved
     */
    public function clear_post_meta_cache($post_id) {
        if (get_post_type($post_id) === 'post') {
            delete_post_meta($post_id, '_has_medium_blocks');
        }
    }

    /**
     * Disable core blocks based on settings
     */
    public function disable_core_blocks() {
        $options = $this->get_options();

        // Note: Publication Style Manager removed - using block patterns instead

        if (!isset($options['disable_core_blocks']) || !$options['disable_core_blocks']) {
            error_log('Medium Blocks: Core block filtering disabled in settings');
            return;
        }

        error_log('Medium Blocks: Applying core block filtering');

        $allowed_blocks = isset($options['allowed_core_blocks']) ? $options['allowed_core_blocks'] : array(
            'core/paragraph',
            'core/heading',
            'core/list',
            'core/image'
        );

        // Add available Medium blocks to allowed list
        $medium_blocks = array(
            'medium-blocks/highlight-text',  // JS-registered
            'medium-blocks/large-quote',     // JS-registered
            'medium-blocks/rich-text',       // JS-registered
            'medium-blocks/clap-counter'     // Server-registered
        );

        $allowed_blocks = array_merge($allowed_blocks, $medium_blocks);

        wp_enqueue_script(
            'medium-blocks-disable-core',
            MEDIUM_BLOCKS_PLUGIN_URL . 'assets/js/disable-core-blocks.js',
            array('wp-blocks', 'wp-dom-ready'),
            MEDIUM_BLOCKS_VERSION
        );

        wp_localize_script(
            'medium-blocks-disable-core',
            'mediumBlocksSettings',
            array('allowedBlocks' => $allowed_blocks)
        );
    }

    /**
     * Modify post content based on settings
     */
    public function modify_post_content($content) {
        if (!is_singular('post')) {
            return $content;
        }

        $options = $this->get_options();

        // Check if we should apply to all posts or just those with Medium blocks
        $apply_to_all = isset($options['apply_to_all_posts']) && $options['apply_to_all_posts'];
        if (!$apply_to_all && !$this->has_medium_blocks()) {
            return $content;
        }

        // Add reading time estimate
        if (isset($options['show_reading_time']) && $options['show_reading_time']) {
            $content = $this->add_reading_time($content);
        }

        // Add Medium badge if enabled
        if (isset($options['show_medium_badge']) && $options['show_medium_badge'] && !empty($options['medium_url'])) {
            $content = $this->add_medium_badge($content, $options['medium_url']);
        }

        return $content;
    }

    /**
     * Maybe disable comments
     */
    public function maybe_disable_comments($open, $post_id) {
        if (!is_singular('post')) {
            return $open;
        }

        $options = $this->get_options();

        if (!isset($options['disable_comments']) || !$options['disable_comments']) {
            return $open;
        }

        // Check if we should apply to all posts or just those with Medium blocks
        $apply_to_all = isset($options['apply_to_all_posts']) && $options['apply_to_all_posts'];
        if (!$apply_to_all && !$this->has_medium_blocks()) {
            return $open;
        }

        return false;
    }

    /**
     * Add reading time estimate
     */
    private function add_reading_time($content) {
        $word_count = str_word_count(strip_tags($content));
        $reading_time = ceil($word_count / 200); // 200 words per minute

        $reading_time_html = '<div class="medium-reading-time">
            <span class="reading-time-icon">📖</span>
            <span class="reading-time-text">' . $reading_time . ' min read</span>
        </div>';

        return $reading_time_html . $content;
    }

    /**
     * Add Medium badge to content
     */
    private function add_medium_badge($content, $medium_url) {
        $badge_html = '<div class="medium-badge-container">
            <a href="' . esc_url($medium_url) . '" target="_blank" rel="noopener noreferrer" class="medium-badge">
                <svg class="medium-logo" width="24" height="24" viewBox="0 0 195 195" fill="currentColor">
                    <path d="M46.533 96.5c0 38.533-31.267 69.8-69.8 69.8S-93.067 135.033-93.067 96.5s31.267-69.8 69.8-69.8 69.8 31.267 69.8 69.8zM22.533 96.5c0 26.533-21.467 48-48 48s-48-21.467-48-48 21.467-48 48-48 48 21.467 48 48z"/>
                    <path d="M108.533 96.5c0 35.467-15.633 64.167-34.833 64.167S38.867 131.967 38.867 96.5s15.633-64.167 34.833-64.167S108.533 61.033 108.533 96.5z"/>
                    <path d="M170.533 96.5c0 30.1-5.567 54.533-12.433 54.533S145.667 126.6 145.667 96.5s5.567-54.533 12.433-54.533S170.533 66.4 170.533 96.5z"/>
                </svg>
                <span class="badge-text">
                    <span class="badge-main">Read on</span>
                    <span class="badge-brand">Medium</span>
                </span>
            </a>
        </div>';

        return $content . $badge_html;
    }
}

// Initialize the plugin
new MediumBlocks();

/**
 * Block categories
 */
function medium_blocks_add_block_category($categories) {
    return array_merge(
        $categories,
        array(
            array(
                'slug'  => 'medium-blocks',
                'title' => __('Medium Blocks', 'medium-blocks'),
                'icon'  => 'edit',
            ),
        )
    );
}
add_filter('block_categories_all', 'medium_blocks_add_block_category', 10, 2);