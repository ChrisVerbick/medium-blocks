<?php
/**
 * Modern Admin Settings Page for Medium Blocks
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$options = get_option('medium_blocks_options', array());
?>

<div class="medium-blocks-admin-wrap">
    <div class="medium-blocks-header">
        <div class="header-content">
            <div class="logo-section">
                <svg class="medium-logo" width="40" height="40" viewBox="0 0 195 195" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M46.533 96.5c0 38.533-31.267 69.8-69.8 69.8S-93.067 135.033-93.067 96.5s31.267-69.8 69.8-69.8 69.8 31.267 69.8 69.8zM22.533 96.5c0 26.533-21.467 48-48 48s-48-21.467-48-48 21.467-48 48-48 48 21.467 48 48z" fill="white"/>
                    <path d="M108.533 96.5c0 35.467-15.633 64.167-34.833 64.167S38.867 131.967 38.867 96.5s15.633-64.167 34.833-64.167S108.533 61.033 108.533 96.5z" fill="white"/>
                    <path d="M170.533 96.5c0 30.1-5.567 54.533-12.433 54.533S145.667 126.6 145.667 96.5s5.567-54.533 12.433-54.533S170.533 66.4 170.533 96.5z" fill="white"/>
                </svg>
                <div class="header-text">
                    <h1><?php _e('Medium Blocks', 'medium-blocks'); ?></h1>
                    <p class="subtitle"><?php _e('Professional article blocks for WordPress', 'medium-blocks'); ?></p>
                </div>
            </div>
            <div class="version-badge">
                <span>v<?php echo MEDIUM_BLOCKS_VERSION; ?></span>
            </div>
        </div>
    </div>

    <div class="admin-content">
        <div class="main-panel">
            <div class="panel-tabs">
                <button class="tab-button active" data-tab="patterns"><?php _e('📰 Block Patterns', 'medium-blocks'); ?></button>
                <button class="tab-button" data-tab="settings"><?php _e('⚙️ Settings', 'medium-blocks'); ?></button>
                <button class="tab-button" data-tab="help"><?php _e('💡 Help', 'medium-blocks'); ?></button>
            </div>

            <!-- Block Patterns Tab -->
            <div class="tab-content active" id="patterns-tab">
                <div class="content-card">
                    <h2><?php _e('🚀 Quick Start with Block Patterns', 'medium-blocks'); ?></h2>
                    <p class="intro-text"><?php _e('Create professional articles instantly with our pre-designed layouts. These patterns appear in your block inserter when creating posts.', 'medium-blocks'); ?></p>

                    <div class="patterns-grid">
                        <div class="pattern-card">
                            <div class="pattern-preview">
                                <div class="preview-icon">📰</div>
                                <h3><?php _e('Article Post', 'medium-blocks'); ?></h3>
                                <p><?php _e('Professional article layout with story header, highlights, and elegant typography', 'medium-blocks'); ?></p>
                            </div>
                            <div class="pattern-actions">
                                <span class="pattern-blocks">📄 Story Header • ✨ Highlights • 💬 Large Quotes • 📝 Paragraphs</span>
                            </div>
                        </div>

                        <div class="pattern-card">
                            <div class="pattern-preview">
                                <div class="preview-icon">⚡</div>
                                <h3><?php _e('Quick Article', 'medium-blocks'); ?></h3>
                                <p><?php _e('Streamlined format for shorter content and quick reads', 'medium-blocks'); ?></p>
                            </div>
                            <div class="pattern-actions">
                                <span class="pattern-blocks">📝 Heading • ✨ Highlight • 💬 Quote</span>
                            </div>
                        </div>

                        <div class="pattern-card">
                            <div class="pattern-preview">
                                <div class="preview-icon">📖</div>
                                <h3><?php _e('Story Article', 'medium-blocks'); ?></h3>
                                <p><?php _e('Narrative-driven layout with rich media and storytelling elements', 'medium-blocks'); ?></p>
                            </div>
                            <div class="pattern-actions">
                                <span class="pattern-blocks">📄 Story Header • 💬 Quotes • ✨ Highlights • 👏 Claps</span>
                            </div>
                        </div>

                        <div class="pattern-card">
                            <div class="pattern-preview">
                                <div class="preview-icon">🔀</div>
                                <h3><?php _e('Mixed Content', 'medium-blocks'); ?></h3>
                                <p><?php _e('Flexible layout combining Medium blocks with standard WordPress content', 'medium-blocks'); ?></p>
                            </div>
                            <div class="pattern-actions">
                                <span class="pattern-blocks">📝 WordPress • ✨ Medium • 🖼️ Images • 📋 Lists</span>
                            </div>
                        </div>
                    </div>

                    <div class="call-to-action">
                        <h4><?php _e('💡 How to Use Patterns', 'medium-blocks'); ?></h4>
                        <ol class="usage-steps">
                            <li><?php _e('Create a new post or edit an existing one', 'medium-blocks'); ?></li>
                            <li><?php _e('Click the + (Block Inserter) button', 'medium-blocks'); ?></li>
                            <li><?php _e('Go to the "Patterns" tab', 'medium-blocks'); ?></li>
                            <li><?php _e('Look for "📰 Article Patterns" category', 'medium-blocks'); ?></li>
                            <li><?php _e('Click any pattern to insert it instantly!', 'medium-blocks'); ?></li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Settings Tab -->
            <div class="tab-content" id="settings-tab">
                <form method="post" action="options.php">
                    <?php settings_fields('medium_blocks_options'); ?>

                    <div class="content-card">
                        <h2><?php _e('📝 Content Settings', 'medium-blocks'); ?></h2>

                        <div class="setting-row">
                            <div class="setting-label">
                                <label for="apply_to_all_posts">
                                    <strong><?php _e('Apply to All Posts', 'medium-blocks'); ?></strong>
                                    <span class="description"><?php _e('Apply Medium styling to all posts, not just those with Medium blocks', 'medium-blocks'); ?></span>
                                </label>
                            </div>
                            <div class="setting-control">
                                <label class="toggle-switch">
                                    <input type="checkbox" name="medium_blocks_options[apply_to_all_posts]" value="1" <?php checked(1, isset($options['apply_to_all_posts']) ? $options['apply_to_all_posts'] : 0); ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                        <div class="setting-row">
                            <div class="setting-label">
                                <label for="show_reading_time">
                                    <strong><?php _e('Show Reading Time', 'medium-blocks'); ?></strong>
                                    <span class="description"><?php _e('Display estimated reading time at the top of posts', 'medium-blocks'); ?></span>
                                </label>
                            </div>
                            <div class="setting-control">
                                <label class="toggle-switch">
                                    <input type="checkbox" name="medium_blocks_options[show_reading_time]" value="1" <?php checked(1, isset($options['show_reading_time']) ? $options['show_reading_time'] : 0); ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                        <div class="setting-row">
                            <div class="setting-label">
                                <label for="show_medium_badge">
                                    <strong><?php _e('Show Medium Badge', 'medium-blocks'); ?></strong>
                                    <span class="description"><?php _e('Display "Read on Medium" badge on posts', 'medium-blocks'); ?></span>
                                </label>
                            </div>
                            <div class="setting-control">
                                <label class="toggle-switch">
                                    <input type="checkbox" name="medium_blocks_options[show_medium_badge]" value="1" <?php checked(1, isset($options['show_medium_badge']) ? $options['show_medium_badge'] : 0); ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                        <div class="setting-row">
                            <div class="setting-label">
                                <label for="medium_url">
                                    <strong><?php _e('Medium Profile URL', 'medium-blocks'); ?></strong>
                                    <span class="description"><?php _e('Your Medium profile URL (for the badge link)', 'medium-blocks'); ?></span>
                                </label>
                            </div>
                            <div class="setting-control">
                                <input type="url" name="medium_blocks_options[medium_url]" value="<?php echo esc_attr(isset($options['medium_url']) ? $options['medium_url'] : ''); ?>" placeholder="https://medium.com/@yourname" class="regular-text">
                            </div>
                        </div>

                        <div class="setting-row">
                            <div class="setting-label">
                                <label for="disable_comments">
                                    <strong><?php _e('Disable Comments', 'medium-blocks'); ?></strong>
                                    <span class="description"><?php _e('Hide comments on posts using Medium blocks', 'medium-blocks'); ?></span>
                                </label>
                            </div>
                            <div class="setting-control">
                                <label class="toggle-switch">
                                    <input type="checkbox" name="medium_blocks_options[disable_comments]" value="1" <?php checked(1, isset($options['disable_comments']) ? $options['disable_comments'] : 0); ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="content-card">
                        <h2><?php _e('🎛️ Editor Settings', 'medium-blocks'); ?></h2>

                        <div class="setting-row">
                            <div class="setting-label">
                                <label for="disable_core_blocks">
                                    <strong><?php _e('Simplified Block Editor', 'medium-blocks'); ?></strong>
                                    <span class="description"><?php _e('Hide most WordPress blocks to focus on article writing', 'medium-blocks'); ?></span>
                                </label>
                            </div>
                            <div class="setting-control">
                                <label class="toggle-switch">
                                    <input type="checkbox" name="medium_blocks_options[disable_core_blocks]" value="1" <?php checked(1, isset($options['disable_core_blocks']) ? $options['disable_core_blocks'] : 0); ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="submit-section">
                        <?php submit_button(__('Save Settings', 'medium-blocks'), 'primary large', 'submit', false); ?>
                    </div>
                </form>
            </div>

            <!-- Help Tab -->
            <div class="tab-content" id="help-tab">
                <div class="content-card">
                    <h2><?php _e('🎯 Available Blocks', 'medium-blocks'); ?></h2>
                    <div class="blocks-grid">
                        <div class="block-card">
                            <div class="block-icon">✨</div>
                            <h4><?php _e('Highlight Text', 'medium-blocks'); ?></h4>
                            <p><?php _e('Emphasize important text with Medium-style highlighting', 'medium-blocks'); ?></p>
                        </div>
                        <div class="block-card">
                            <div class="block-icon">💬</div>
                            <h4><?php _e('Large Quote', 'medium-blocks'); ?></h4>
                            <p><?php _e('Display prominent quotes in Medium\'s signature style', 'medium-blocks'); ?></p>
                        </div>
                        <div class="block-card">
                            <div class="block-icon">📝</div>
                            <h4><?php _e('Rich Text', 'medium-blocks'); ?></h4>
                            <p><?php _e('Enhanced text editor with professional typography', 'medium-blocks'); ?></p>
                        </div>
                        <div class="block-card">
                            <div class="block-icon">👏</div>
                            <h4><?php _e('Clap Counter', 'medium-blocks'); ?></h4>
                            <p><?php _e('Add Medium\'s iconic clap system for reader engagement', 'medium-blocks'); ?></p>
                        </div>
                        <div class="block-card">
                            <div class="block-icon">📄</div>
                            <h4><?php _e('Story Header', 'medium-blocks'); ?></h4>
                            <p><?php _e('Professional article header with title and subtitle', 'medium-blocks'); ?></p>
                        </div>
                        <div class="block-card">
                            <div class="block-icon">📊</div>
                            <h4><?php _e('Reading Progress', 'medium-blocks'); ?></h4>
                            <p><?php _e('Visual reading progress indicator for long articles', 'medium-blocks'); ?></p>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <h2><?php _e('❓ Need Help?', 'medium-blocks'); ?></h2>
                    <div class="help-sections">
                        <div class="help-item">
                            <h4><?php _e('Getting Started', 'medium-blocks'); ?></h4>
                            <p><?php _e('Use our block patterns for instant professional article layouts. They include all the essential elements for great storytelling.', 'medium-blocks'); ?></p>
                        </div>
                        <div class="help-item">
                            <h4><?php _e('Typography', 'medium-blocks'); ?></h4>
                            <p><?php _e('Medium blocks automatically apply professional typography with Charter serif font and optimized line spacing for better readability.', 'medium-blocks'); ?></p>
                        </div>
                        <div class="help-item">
                            <h4><?php _e('Block Editor Tips', 'medium-blocks'); ?></h4>
                            <p><?php _e('Enable "Simplified Block Editor" to focus on article blocks. This hides distracting blocks and helps you focus on writing great content.', 'medium-blocks'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');

            // Remove active class from all tabs and contents
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));

            // Add active class to clicked tab and corresponding content
            this.classList.add('active');
            document.getElementById(targetTab + '-tab').classList.add('active');
        });
    });
});
</script>