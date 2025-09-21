<?php
/**
 * Dynamic CSS styles for Medium layout
 * This file generates CSS based on plugin settings
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Get plugin options
$options = get_option('medium_blocks_options', array());
$content_width = isset($options['content_width']) ? intval($options['content_width']) : 740;
$font_family = isset($options['font_family']) ? $options['font_family'] : 'charter';
$font_size = isset($options['font_size']) ? intval($options['font_size']) : 20;
$line_height = isset($options['line_height']) ? floatval($options['line_height']) : 1.58;
$enable_dark_mode = isset($options['enable_dark_mode']) ? $options['enable_dark_mode'] : 1;

// Set content type header
header('Content-Type: text/css');

// Font family mappings
$font_families = array(
    'charter' => 'Charter, "Bitstream Charter", "Sitka Text", Cambria, serif',
    'georgia' => 'Georgia, serif',
    'lora' => '"Lora", serif',
    'crimson' => '"Crimson Text", serif',
    'source-serif' => '"Source Serif Pro", serif'
);

$selected_font = isset($font_families[$font_family]) ? $font_families[$font_family] : $font_families['charter'];

?>
/* Medium Layout Styles */
body.medium-layout {
    background: <?php echo $enable_dark_mode ? 'light-dark(#ffffff, #0a0a0a)' : '#ffffff'; ?>;
    color: <?php echo $enable_dark_mode ? 'light-dark(rgba(0,0,0,0.8), rgba(255,255,255,0.8))' : 'rgba(0,0,0,0.8)'; ?>;
    line-height: <?php echo $line_height; ?>;
}

<?php if ($enable_dark_mode): ?>
/* Dark mode fallback for older browsers */
@media (prefers-color-scheme: dark) {
    body.medium-layout {
        background: #0a0a0a;
        color: rgba(255,255,255,0.8);
    }

    .medium-layout .site-main,
    .medium-layout main {
        background: #0a0a0a;
    }
}
<?php endif; ?>

.medium-layout .site-main,
.medium-layout main {
    max-width: <?php echo $content_width; ?>px;
    margin: 0 auto;
    padding: 2rem 1.5rem;
    font-family: <?php echo $selected_font; ?>;
    font-size: <?php echo $font_size; ?>px;
    line-height: <?php echo $line_height; ?>;
    background: inherit;
}

.medium-layout .entry-header {
    margin-bottom: 3rem;
    text-align: left;
    border: none;
    padding: 0;
}

.medium-layout .entry-title {
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    font-size: 2.5rem;
    font-weight: 700;
    line-height: 1.2;
    color: <?php echo $enable_dark_mode ? 'light-dark(rgba(0,0,0,0.9), rgba(255,255,255,0.9))' : 'rgba(0,0,0,0.9)'; ?>;
    margin: 0 0 1rem 0;
    letter-spacing: -0.02em;
}

.medium-layout .entry-meta {
    color: <?php echo $enable_dark_mode ? 'light-dark(rgba(0,0,0,0.6), rgba(255,255,255,0.6))' : 'rgba(0,0,0,0.6)'; ?>;
    font-size: 0.875rem;
    margin-bottom: 2rem;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

.medium-layout .entry-content {
    font-family: <?php echo $selected_font; ?>;
    font-size: <?php echo $font_size; ?>px;
    line-height: <?php echo $line_height; ?>;
    color: <?php echo $enable_dark_mode ? 'light-dark(rgba(0,0,0,0.8), rgba(255,255,255,0.8))' : 'rgba(0,0,0,0.8)'; ?>;
}

.medium-layout .entry-content p {
    margin-bottom: 1.5rem;
    font-weight: 400;
}

.medium-layout .entry-content h1,
.medium-layout .entry-content h2,
.medium-layout .entry-content h3,
.medium-layout .entry-content h4,
.medium-layout .entry-content h5,
.medium-layout .entry-content h6 {
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    font-weight: 700;
    color: <?php echo $enable_dark_mode ? 'light-dark(rgba(0,0,0,0.9), rgba(255,255,255,0.9))' : 'rgba(0,0,0,0.9)'; ?>;
    margin: 2rem 0 1rem 0;
    letter-spacing: -0.01em;
}

.medium-layout .entry-content h2 {
    font-size: 1.75rem;
    line-height: 1.3;
}

.medium-layout .entry-content h3 {
    font-size: 1.5rem;
    line-height: 1.35;
}

.medium-layout .entry-content a {
    color: <?php echo $enable_dark_mode ? 'light-dark(#1a8917, #5cb85c)' : '#1a8917'; ?>;
    text-decoration: underline;
    text-decoration-color: <?php echo $enable_dark_mode ? 'light-dark(rgba(26, 137, 23, 0.3), rgba(92, 184, 92, 0.3))' : 'rgba(26, 137, 23, 0.3)'; ?>;
    text-underline-offset: 0.125em;
    transition: text-decoration-color 0.2s ease;
}

.medium-layout .entry-content a:hover {
    text-decoration-color: currentColor;
}

/* Reading time indicator */
.medium-reading-time {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 2rem;
    padding: 0.75rem 1rem;
    background: <?php echo $enable_dark_mode ? 'light-dark(rgba(0,0,0,0.05), rgba(255,255,255,0.1))' : 'rgba(0,0,0,0.05)'; ?>;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    color: <?php echo $enable_dark_mode ? 'light-dark(rgba(0,0,0,0.6), rgba(255,255,255,0.6))' : 'rgba(0,0,0,0.6)'; ?>;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

.reading-time-icon {
    font-size: 1rem;
}

/* Medium badge styles */
.medium-badge-container {
    margin: 3rem 0 2rem 0;
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid <?php echo $enable_dark_mode ? 'light-dark(rgba(0,0,0,0.1), rgba(255,255,255,0.1))' : 'rgba(0,0,0,0.1)'; ?>;
}

.medium-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: #000000;
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 500;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.medium-badge:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
    color: white;
    text-decoration: none;
}

.medium-logo {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

.badge-text {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    line-height: 1.2;
}

.badge-main {
    font-size: 0.75rem;
    opacity: 0.8;
}

.badge-brand {
    font-size: 0.875rem;
    font-weight: 600;
}

/* Responsive design */
@media (max-width: 768px) {
    .medium-layout .site-main,
    .medium-layout main {
        padding: 1.5rem 1rem;
        font-size: <?php echo max(16, $font_size - 2); ?>px;
    }

    .medium-layout .entry-title {
        font-size: 2rem;
    }

    .medium-layout .entry-content h2 {
        font-size: 1.5rem;
    }

    .medium-layout .entry-content h3 {
        font-size: 1.25rem;
    }

    .medium-badge {
        padding: 0.625rem 1.25rem;
        font-size: 0.8125rem;
    }

    .medium-logo {
        width: 20px;
        height: 20px;
    }
}