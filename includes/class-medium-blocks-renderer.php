<?php
/**
 * Block renderer class for Medium Blocks plugin
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class MediumBlocksRenderer {

    /**
     * Common sanitization for attributes with enhanced security
     *
     * @since 1.0.0
     * @param array $attributes Block attributes
     * @param array $fields Field definitions with sanitization types
     * @return array Sanitized attributes
     */
    private function sanitize_common_attributes($attributes, $fields) {
        $sanitized = array();

        foreach ($fields as $field => $type) {
            $value = isset($attributes[$field]) ? $attributes[$field] : '';

            switch ($type) {
                case 'html':
                    // Enhanced HTML sanitization with allowed tags
                    $allowed_html = wp_kses_allowed_html('post');
                    $sanitized[$field] = wp_kses($value, $allowed_html);
                    break;
                case 'url':
                    $sanitized[$field] = esc_url_raw($value);
                    // Additional URL validation
                    if (!empty($sanitized[$field]) && !filter_var($sanitized[$field], FILTER_VALIDATE_URL)) {
                        $sanitized[$field] = '';
                    }
                    break;
                case 'text':
                    $sanitized[$field] = sanitize_text_field($value);
                    break;
                case 'attr':
                    $sanitized[$field] = sanitize_html_class($value);
                    break;
                case 'bool':
                    $sanitized[$field] = (bool) $value;
                    break;
                case 'array':
                    $sanitized[$field] = is_array($value) ? array_map('sanitize_text_field', $value) : array();
                    break;
                case 'number':
                    $sanitized[$field] = is_numeric($value) ? intval($value) : 0;
                    break;
                case 'email':
                    $sanitized[$field] = sanitize_email($value);
                    break;
                default:
                    $sanitized[$field] = sanitize_text_field($value);
            }
        }

        return $sanitized;
    }

    /**
     * Render highlight text block
     */
    public function render_highlight_text_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'content' => 'html',
            'highlightColor' => 'attr',
            'textColor' => 'attr'
        ));

        if (empty($attrs['content'])) return '';

        $highlight_color = !empty($attrs['highlightColor']) ? $attrs['highlightColor'] : '#ffeb3b';
        $text_color = !empty($attrs['textColor']) ? $attrs['textColor'] : '';

        $style = 'background-color: ' . $highlight_color . ';';
        if ($text_color) {
            $style .= ' color: ' . $text_color . ';';
        }

        return '<span class="wp-block-medium-blocks-highlight-text" style="' . $style . '" role="text" aria-label="Highlighted text">' . $attrs['content'] . '</span>';
    }

    /**
     * Render large quote block
     */
    public function render_large_quote_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'content' => 'html',
            'citation' => 'text',
            'size' => 'attr'
        ));

        if (empty($attrs['content'])) return '';

        $size_class = !empty($attrs['size']) ? 'size-' . $attrs['size'] : 'size-large';

        $output = '<blockquote class="wp-block-medium-blocks-large-quote ' . $size_class . '" role="blockquote" aria-label="Quote">';
        $output .= '<p class="quote-content">' . $attrs['content'] . '</p>';
        if (!empty($attrs['citation'])) {
            $output .= '<cite class="quote-citation" role="citation">— ' . $attrs['citation'] . '</cite>';
        }
        $output .= '</blockquote>';

        return $output;
    }

    /**
     * Render story header block
     */
    public function render_story_header_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'title' => 'text',
            'subtitle' => 'text',
            'featuredImage' => 'url',
            'imageAlt' => 'attr',
            'showDate' => 'bool',
            'customDate' => 'text'
        ));

        $output = '<header class="wp-block-medium-blocks-story-header" role="banner" aria-label="Article header">';

        if (!empty($attrs['featuredImage'])) {
            $output .= '<div class="story-featured-image">';
            $output .= '<img src="' . $attrs['featuredImage'] . '" alt="' . $attrs['imageAlt'] . '" loading="lazy" decoding="async" />';
            $output .= '</div>';
        }

        if (!empty($attrs['title'])) {
            $output .= '<h1 class="story-title" id="story-title">' . $attrs['title'] . '</h1>';
        }

        if (!empty($attrs['subtitle'])) {
            $output .= '<p class="story-subtitle" aria-describedby="story-title">' . $attrs['subtitle'] . '</p>';
        }

        if ($attrs['showDate']) {
            $date = !empty($attrs['customDate']) ? $attrs['customDate'] : date_i18n(get_option('date_format'));
            $output .= '<time class="story-date" datetime="' . esc_attr(date('c')) . '" aria-label="Publication date">' . $date . '</time>';
        }

        $output .= '</header>';

        return $output;
    }

    /**
     * Render divider block
     */
    public function render_divider_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'style' => 'attr',
            'width' => 'attr',
            'alignment' => 'attr'
        ));

        $style = !empty($attrs['style']) ? $attrs['style'] : 'dots';
        $width = !empty($attrs['width']) ? $attrs['width'] : 'normal';
        $alignment = !empty($attrs['alignment']) ? $attrs['alignment'] : 'center';

        $classes = "wp-block-medium-blocks-divider style-{$style} width-{$width} align-{$alignment}";

        if ($style === 'dots') {
            return '<div class="' . $classes . '"><span>• • •</span></div>';
        } elseif ($style === 'line') {
            return '<hr class="' . $classes . '" />';
        } else {
            return '<div class="' . $classes . '"><span>* * *</span></div>';
        }
    }

    /**
     * Render author card block
     */
    public function render_author_card_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'authorName' => 'text',
            'authorImage' => 'url',
            'authorBio' => 'html',
            'authorUrl' => 'url',
            'followersCount' => 'text',
            'showFollowButton' => 'bool'
        ));

        $output = '<div class="wp-block-medium-blocks-author-card">';

        if (!empty($attrs['authorImage'])) {
            $output .= '<div class="author-avatar">';
            $output .= '<img src="' . $attrs['authorImage'] . '" alt="' . $attrs['authorName'] . '" />';
            $output .= '</div>';
        }

        $output .= '<div class="author-info">';

        if (!empty($attrs['authorName'])) {
            $name_element = '<h4 class="author-name">' . $attrs['authorName'] . '</h4>';
            if (!empty($attrs['authorUrl'])) {
                $name_element = '<a href="' . $attrs['authorUrl'] . '" class="author-link">' . $name_element . '</a>';
            }
            $output .= $name_element;
        }

        if (!empty($attrs['authorBio'])) {
            $output .= '<p class="author-bio">' . $attrs['authorBio'] . '</p>';
        }

        if (!empty($attrs['followersCount'])) {
            $output .= '<div class="author-stats">' . $attrs['followersCount'] . ' followers</div>';
        }

        if ($attrs['showFollowButton'] && !empty($attrs['authorUrl'])) {
            $output .= '<a href="' . $attrs['authorUrl'] . '" class="follow-button">Follow</a>';
        }

        $output .= '</div></div>';

        return $output;
    }

    /**
     * Render reading progress block
     */
    public function render_reading_progress_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'position' => 'attr',
            'color' => 'attr',
            'thickness' => 'attr'
        ));

        $position = !empty($attrs['position']) ? $attrs['position'] : 'top';
        $color = !empty($attrs['color']) ? $attrs['color'] : '#1a8917';
        $thickness = !empty($attrs['thickness']) ? $attrs['thickness'] : '3';

        $output = '<div class="wp-block-medium-blocks-reading-progress position-' . $position . '">';
        $output .= '<div class="progress-bar" style="background-color: ' . $color . '; height: ' . $thickness . 'px;"></div>';
        $output .= '</div>';

        // Add JavaScript for progress calculation
        $output .= '<script>
        document.addEventListener("DOMContentLoaded", function() {
            const progressBar = document.querySelector(".wp-block-medium-blocks-reading-progress .progress-bar");
            if (progressBar) {
                window.addEventListener("scroll", function() {
                    const scrolled = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
                    progressBar.style.width = Math.min(scrolled, 100) + "%";
                });
            }
        });
        </script>';

        return $output;
    }

    /**
     * Render clap counter block
     */
    public function render_clap_counter_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'initialCount' => 'attr',
            'maxClaps' => 'attr',
            'position' => 'attr'
        ));

        $initial_count = !empty($attrs['initialCount']) ? intval($attrs['initialCount']) : 0;
        $max_claps = !empty($attrs['maxClaps']) ? intval($attrs['maxClaps']) : 50;
        $position = !empty($attrs['position']) ? $attrs['position'] : 'left';

        $output = '<div class="wp-block-medium-blocks-clap-counter position-' . $position . '" role="complementary" aria-label="Clap counter">';
        $output .= '<button class="clap-button" data-max-claps="' . $max_claps . '" aria-label="Clap for this article" aria-describedby="clap-count-' . uniqid() . '">';
        $output .= '<svg class="clap-icon" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">';
        $output .= '<path d="M11.37.83L12.78 2.25c.54.54.84 1.28.84 2.05v5.17c0 .77-.3 1.51-.84 2.05L12.78 11.5c-.54.54-1.28.84-2.05.84s-1.51-.3-2.05-.84L8.66 11.5c-.54-.54-.84-1.28-.84-2.05V4.3c0-.77.3-1.51.84-2.05L9.7.83c.54-.54 1.28-.84 2.05-.84s1.51.3 2.05.84z"/>';
        $output .= '</svg>';
        $output .= '<span class="clap-count" id="clap-count-' . uniqid() . '" aria-live="polite">' . $initial_count . '</span>';
        $output .= '</button>';
        $output .= '</div>';

        // Add JavaScript for clap functionality
        $output .= '<script>
        document.addEventListener("DOMContentLoaded", function() {
            const clapButton = document.querySelector(".wp-block-medium-blocks-clap-counter .clap-button");
            if (clapButton) {
                let currentClaps = ' . $initial_count . ';
                let userClaps = 0;
                const maxClaps = parseInt(clapButton.dataset.maxClaps);

                clapButton.addEventListener("click", function() {
                    if (userClaps < maxClaps) {
                        userClaps++;
                        currentClaps++;
                        this.querySelector(".clap-count").textContent = currentClaps;
                        this.classList.add("clapped");
                        setTimeout(() => this.classList.remove("clapped"), 300);
                    }
                });
            }
        });
        </script>';

        return $output;
    }

    /**
     * Render story footer block
     */
    public function render_story_footer_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'title' => 'text',
            'description' => 'html',
            'callToAction' => 'text',
            'actionUrl' => 'url',
            'showStats' => 'bool',
            'readTime' => 'text',
            'publishDate' => 'text'
        ));

        $output = '<div class="wp-block-medium-blocks-story-footer">';

        if (!empty($attrs['title'])) {
            $output .= '<h3 class="footer-title">' . $attrs['title'] . '</h3>';
        }

        if (!empty($attrs['description'])) {
            $output .= '<p class="footer-description">' . $attrs['description'] . '</p>';
        }

        if ($attrs['showStats']) {
            $output .= '<div class="story-stats">';
            if (!empty($attrs['readTime'])) {
                $output .= '<span class="read-time">📖 ' . $attrs['readTime'] . ' min read</span>';
            }
            if (!empty($attrs['publishDate'])) {
                $output .= '<span class="publish-date">📅 ' . $attrs['publishDate'] . '</span>';
            }
            $output .= '</div>';
        }

        if (!empty($attrs['callToAction']) && !empty($attrs['actionUrl'])) {
            $output .= '<div class="footer-action">';
            $output .= '<a href="' . $attrs['actionUrl'] . '" class="action-button">' . $attrs['callToAction'] . '</a>';
            $output .= '</div>';
        }

        $output .= '</div>';

        return $output;
    }

    /**
     * Render rich text block
     *
     * @since 1.1.0
     * @param array $attributes Block attributes
     * @return string Rendered HTML
     */
    public function render_rich_text_block($attributes) {
        $attrs = $this->sanitize_common_attributes($attributes, array(
            'content' => 'html',
            'textAlign' => 'attr',
            'fontSize' => 'number',
            'fontFamily' => 'text',
            'lineHeight' => 'text',
            'backgroundColor' => 'attr',
            'textColor' => 'attr',
            'padding' => 'array',
            'margin' => 'array',
            'enableDropCap' => 'bool',
            'dropCapText' => 'text'
        ));

        if (empty($attrs['content'])) return '';

        // Build inline styles
        $styles = array();

        if (!empty($attrs['textAlign'])) {
            $styles[] = 'text-align: ' . $attrs['textAlign'];
        }

        if (!empty($attrs['fontSize'])) {
            $styles[] = 'font-size: ' . $attrs['fontSize'] . 'px';
        }

        if (!empty($attrs['fontFamily'])) {
            $styles[] = 'font-family: ' . $attrs['fontFamily'];
        }

        if (!empty($attrs['lineHeight'])) {
            $styles[] = 'line-height: ' . $attrs['lineHeight'];
        }

        if (!empty($attrs['backgroundColor'])) {
            $styles[] = 'background-color: ' . $attrs['backgroundColor'];
        }

        if (!empty($attrs['textColor'])) {
            $styles[] = 'color: ' . $attrs['textColor'];
        }

        // Handle padding
        if (!empty($attrs['padding']) && is_array($attrs['padding'])) {
            $padding_parts = array();
            foreach ($attrs['padding'] as $side => $value) {
                if (!empty($value)) {
                    $padding_parts[] = 'padding-' . $side . ': ' . $value . 'px';
                }
            }
            if (!empty($padding_parts)) {
                $styles[] = implode('; ', $padding_parts);
            }
        }

        // Handle margin
        if (!empty($attrs['margin']) && is_array($attrs['margin'])) {
            $margin_parts = array();
            foreach ($attrs['margin'] as $side => $value) {
                if (!empty($value)) {
                    $margin_parts[] = 'margin-' . $side . ': ' . $value . 'px';
                }
            }
            if (!empty($margin_parts)) {
                $styles[] = implode('; ', $margin_parts);
            }
        }

        $style_attr = !empty($styles) ? ' style="' . implode('; ', $styles) . '"' : '';

        $output = '<div class="wp-block-medium-blocks-rich-text"' . $style_attr . '>';

        // Add drop cap if enabled
        if ($attrs['enableDropCap'] && !empty($attrs['dropCapText'])) {
            $drop_cap_styles = array(
                'float: left',
                'font-size: 4em',
                'line-height: 0.8',
                'margin-right: 0.1em',
                'margin-top: 0.1em',
                'font-weight: bold'
            );

            if (!empty($attrs['fontFamily'])) {
                $drop_cap_styles[] = 'font-family: ' . $attrs['fontFamily'];
            }

            $output .= '<span class="drop-cap" style="' . implode('; ', $drop_cap_styles) . '">' .
                      esc_html($attrs['dropCapText']) . '</span>';
        }

        // Add the rich text content
        $output .= $attrs['content'];
        $output .= '</div>';

        return $output;
    }
}