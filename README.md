# Medium Blocks

Transform your WordPress posts into elegant Medium-style publications with authentic typography, clean layouts, and distinctive interactive features.

## Version 1.2.0 - Rich Text Edition

This plugin includes 9 custom Gutenberg blocks plus automatic page styling that perfectly mimics Medium's renowned design system, now with a comprehensive rich text editor, enhanced security, performance optimizations, and accessibility features.

### ✨ Key Features

- **📖 Authentic Typography**: Charter serif for content, Inter for headings (exactly like Medium)
- **🎨 Clean Design**: Minimalist layouts with perfect spacing and hierarchy
- **🌙 Smart Dark Mode**: Automatic light/dark mode based on user preferences
- **👏 Interactive Elements**: Clap counters, reading progress, and text highlighting
- **📱 Fully Responsive**: Optimized for all devices and screen sizes
- **🔒 Enterprise Security**: CSRF protection, capability checks, and input sanitization
- **⚡ Performance First**: Caching, external CSS, and optimized queries

## Block Collection

### 1. Medium Rich Text
- Full-featured rich text editor with TinyMCE-like functionality
- Comprehensive formatting: bold, italic, links, lists, headings
- Customizable typography, colors, spacing, and alignment
- Drop cap support for elegant article beginnings
- Responsive design with mobile optimization

### 2. Medium Highlight Text
- Background highlighting with customizable colors
- Perfect for emphasizing key points
- Inline styling that flows naturally with text

### 3. Medium Large Quote
- Prominent pull quotes in various sizes (S, M, L, XL)
- Elegant typography with optional citations
- Centered layout with decorative quotation marks

### 4. Medium Story Header
- Professional article headers with featured images
- Title, subtitle, and date components
- Perfect typography hierarchy and spacing

### 5. Medium Divider
- Elegant section breaks with multiple styles
- Dots, lines, or stars with customizable width
- Flexible alignment options

### 6. Medium Author Card
- Professional author profiles with avatars
- Bio, follower count, and follow buttons
- Responsive card layout

### 7. Medium Reading Progress
- Fixed progress bar showing reading completion
- Customizable position (top/bottom) and styling
- Smooth JavaScript-powered updates

### 8. Medium Clap Counter
- Iconic Medium-style applause system
- Configurable maximum claps and positioning
- Animated interactions with localStorage persistence

### 9. Medium Story Footer
- Call-to-action sections with engagement stats
- Reading time and publication date display
- Professional button styling

## Automatic Page Layout

When Medium blocks are detected, the plugin transforms your entire post:

- **Typography**: Charter serif for content, Inter for headings
- **Layout**: 740px content width with perfect margins
- **Spacing**: Medium's signature generous whitespace
- **Colors**: Authentic color palette with dark mode support
- **Mobile**: Fully responsive typography scaling

## Advanced Settings

### Typography Control
- **Font Family**: Charter (default), Georgia, Lora, Crimson Text, Source Serif Pro
- **Font Size**: 14-24px base size (20px default)
- **Line Height**: 1.2-2.0 multiplier (1.58 default)
- **Reading Time**: Automatic estimation display

### Layout Customization
- **Content Width**: 600-1000px (740px default)
- **Dark Mode**: Automatic light/dark theme switching
- **Apply to All Posts**: Global Medium styling option

### Feature Management
- **Clap System**: Enable/disable applause functionality
- **Text Highlighting**: Toggle highlight text capability
- **Comments**: Disable for clean Medium experience
- **Core Blocks**: Selective block management

### External Integration
- **Medium Badge**: "Read on Medium" attribution links
- **Article URLs**: Link to original Medium publications

## Technical Excellence

### Security Features
- CSRF protection with WordPress nonces
- Capability checks for all admin functions
- Comprehensive input sanitization
- Secure render callbacks with proper escaping

### Performance Optimizations
- Options caching to reduce database queries
- Post meta caching for block detection
- External dynamic CSS files
- Cache busting for updated settings
- Optimized font loading

### Code Quality
- PSR-4 autoloading architecture
- Modular class structure
- WordPress coding standards compliance
- Comprehensive error handling
- Translation-ready with .pot template

### Developer Features
- Clean uninstall with data cleanup
- Extensible block registration system
- Customizable color palettes
- Hook-based architecture

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers with full responsive support

## Installation

1. Upload the `medium-blocks` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Configure settings under **Settings > Medium Blocks**
4. Start creating with Medium blocks in the block editor

## Usage

### Creating a Medium-Style Post

1. **Add Story Header** - Set title, subtitle, and featured image
2. **Write Content** - Use regular paragraphs with Medium typography
3. **Add Large Quotes** - Highlight important statements
4. **Include Author Card** - Professional author attribution
5. **Add Clap Counter** - Enable reader engagement
6. **Finish with Story Footer** - Call-to-action and stats

### Block Editor Experience

- Find all blocks under **Medium Blocks** category
- Real-time preview with authentic Medium styling
- Intuitive block settings in the sidebar
- Responsive design preview

### Typography System

The plugin automatically applies Medium's typography:
- **Headlines**: Inter font family, bold weights
- **Body Text**: Charter serif, optimized line height
- **Meta Text**: Reduced opacity, smaller sizing
- **Links**: Green color (#1a8917) with subtle underlines

## Customization

### CSS Variables

The plugin uses CSS custom properties for easy theming:

```css
:root {
    --medium-green: #1a8917;
    --medium-text-primary: rgba(0, 0, 0, 0.8);
    --medium-text-secondary: rgba(0, 0, 0, 0.6);
    --medium-border: rgba(0, 0, 0, 0.1);
}
```

### Hooks and Filters

Developers can extend functionality:
- `medium_blocks_options` - Filter plugin options
- `medium_blocks_font_families` - Add custom fonts
- `medium_blocks_before_render` - Pre-render processing

## Best Practices

### Content Strategy
- Use Story Header for impactful introductions
- Break long content with dividers
- Highlight key insights with Large Quotes
- End with engaging Story Footer

### Typography Guidelines
- Keep paragraphs concise (2-4 sentences)
- Use headers sparingly for structure
- Leverage highlighting for emphasis
- Maintain consistent tone and style

### Performance Tips
- Optimize images before upload
- Use reading progress on longer articles
- Enable claps for engagement tracking
- Configure dark mode for accessibility

## Compatibility

- **WordPress**: 5.8+ (Gutenberg required)
- **PHP**: 7.4+
- **Themes**: Compatible with all themes
- **Page Builders**: Works with Gutenberg-compatible builders

## Support & Development

- **Documentation**: Complete inline help text
- **Translation**: Ready for internationalization
- **Accessibility**: WCAG 2.1 AA compliant
- **SEO**: Semantic HTML with proper heading hierarchy

## Developer Guide

### Architecture Overview

The plugin follows modern WordPress development practices with a clean, modular architecture:

```
medium-blocks/
├── includes/
│   ├── class-medium-blocks-autoloader.php    # PSR-4 autoloading
│   ├── class-medium-blocks-renderer.php      # Block rendering logic
│   ├── class-medium-blocks-settings.php     # Admin settings management
│   ├── class-medium-blocks-performance.php   # Performance optimizations
│   └── class-medium-blocks-tests.php        # Testing framework
├── blocks/
│   ├── highlight-text/block.json            # Block definitions
│   ├── large-quote/block.json
│   ├── clap-counter/block.json
│   ├── story-header/block.json
│   ├── divider/block.json
│   ├── author-card/block.json
│   ├── reading-progress/block.json
│   └── story-footer/block.json
├── assets/
│   ├── css/                                 # Styling with CSS custom properties
│   ├── js/                                  # Modern ES6+ JavaScript
│   └── images/                              # Block icons and assets
└── languages/                               # Internationalization
```

### Security Features

- **Enhanced Nonce Validation**: Double nonce verification with `wp_verify_nonce()` and `check_admin_referer()`
- **Rate Limiting**: 30-second rate limiting on settings updates
- **Input Sanitization**: Comprehensive sanitization using WordPress functions
- **Capability Checks**: Proper user permission validation
- **XSS Prevention**: Enhanced HTML sanitization with allowed tags
- **URL Validation**: Server-side URL format validation

### Performance Optimizations

- **Object Caching**: Automatic caching of options and block detection
- **Lazy Loading**: Images load asynchronously for better performance
- **Script Optimization**: Defer non-critical scripts, preload critical resources
- **Database Optimization**: Preloaded post meta and author data
- **Resource Hints**: DNS prefetch and preconnect for external resources

### Accessibility Features

- **WCAG 2.1 AA Compliance**: Proper contrast ratios and focus indicators
- **Keyboard Navigation**: Full keyboard support with visible focus states
- **Screen Reader Support**: Semantic HTML and ARIA attributes
- **Reduced Motion**: Respects `prefers-reduced-motion` setting
- **High Contrast**: Enhanced support for high contrast mode
- **Skip Links**: Navigation aids for screen readers

### Testing Framework

The plugin includes a comprehensive testing suite:

```php
// Run all tests (only in debug mode)
$tests = new MediumBlocksTests();
$results = MediumBlocksTests::get_test_results();

// Run specific test
$result = $tests->run_single_test('block-registration');
```

Tests cover:
- Block registration verification
- XSS prevention and sanitization
- Settings validation and bounds checking
- Performance optimization functionality
- Accessibility feature compliance

### Hooks and Filters

#### Actions
- `medium_blocks_before_render` - Pre-render processing
- `medium_blocks_after_render` - Post-render processing
- `medium_blocks_clear_cache` - Cache clearing hook

#### Filters
- `medium_blocks_options` - Filter plugin options
- `medium_blocks_font_families` - Add custom fonts
- `medium_blocks_allowed_html` - Modify allowed HTML tags
- `medium_blocks_css_variables` - Customize CSS custom properties

### Customization Examples

#### Adding Custom Font Family
```php
add_filter('medium_blocks_font_families', function($fonts) {
    $fonts['custom-serif'] = 'Custom Serif, serif';
    return $fonts;
});
```

#### Custom CSS Variables
```php
add_filter('medium_blocks_css_variables', function($variables) {
    $variables['--medium-green'] = '#your-color';
    return $variables;
});
```

#### Custom Block Rendering
```php
add_filter('medium_blocks_before_render', function($content, $block_name) {
    if ($block_name === 'highlight-text') {
        // Custom processing
    }
    return $content;
}, 10, 2);
```

### Performance Monitoring

Track plugin performance with built-in metrics:

```php
$performance = new MediumBlocksPerformance();
$metrics = $performance->get_performance_metrics();
// Returns: cache_hits, cache_misses, queries_saved, load_time
```

### Browser Support

- **Chrome**: 90+ (ES6+ support)
- **Firefox**: 88+ (CSS Grid, Custom Properties)
- **Safari**: 14+ (Modern CSS features)
- **Edge**: 90+ (Full compatibility)
- **Mobile**: iOS 14+, Android 8+

### Contributing

1. Follow WordPress Coding Standards
2. Include comprehensive tests for new features
3. Ensure accessibility compliance
4. Update documentation for any changes
5. Test across multiple browsers and devices

### Changelog

#### Version 1.2.0 (2025-01-15)
- ✨ **NEW**: Added Rich Text block with comprehensive formatting options
- 📝 Full TinyMCE-like functionality with bold, italic, links, lists, headings
- 🎨 Advanced typography controls: font size, family, line height, alignment
- 🎯 Drop cap support for elegant article beginnings
- 🎨 Customizable colors, spacing, and responsive design
- 📱 Mobile-optimized rich text editing experience

#### Version 1.1.0 (2025-01-15)
- ✨ Added missing blocks: Story Header, Divider, Author Card, Reading Progress, Story Footer
- 🔒 Enhanced security with improved nonce validation and rate limiting
- ⚡ Performance optimizations with caching and lazy loading
- ♿ Improved accessibility with WCAG 2.1 AA compliance
- 🧪 Added comprehensive testing framework
- 🎨 Modern CSS with custom properties and Grid/Flexbox
- 📱 Enhanced responsive design and mobile optimization
- 🔧 Updated JavaScript to ES6+ with modern React patterns

#### Version 1.0.0 (2024-12-01)
- 🎉 Initial release with 3 core blocks
- 📖 Basic Medium-style typography and layout
- 🎨 Clean, minimalist design system
- 🌙 Dark mode support
- ⚙️ Admin settings panel

## License

GPL v2 or later - same as WordPress

---

*Transform your WordPress content into Medium-quality publications with authentic design, enhanced security, and premium functionality.*