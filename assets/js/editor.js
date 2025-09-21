/**
 * Medium Blocks Editor JavaScript
 * Simple block registrations for Gutenberg editor
 *
 * @since 1.2.0
 */

(function() {
    'use strict';

    const { registerBlockType } = wp.blocks;
    const { createElement: h, Fragment } = wp.element;
    const { InspectorControls, RichText, ColorPalette, MediaUpload } = wp.blockEditor;
    const { PanelBody, Button, SelectControl, TextControl, ToggleControl, RangeControl } = wp.components;
    const { __ } = wp.i18n;

    // Simple editor components for each block
    const blocks = {
        'medium-blocks/highlight-text': {
            edit: function(props) {
                const { attributes, setAttributes } = props;
                return h(Fragment, {},
                    h(InspectorControls, {},
                        h(PanelBody, { title: __('Highlight Settings', 'medium-blocks') },
                            h('p', {}, __('Highlight Color:', 'medium-blocks')),
                            h(ColorPalette, {
                                value: attributes.highlightColor,
                                onChange: (color) => setAttributes({ highlightColor: color })
                            })
                        )
                    ),
                    h(RichText, {
                        tagName: 'span',
                        value: attributes.content,
                        onChange: (content) => setAttributes({ content }),
                        placeholder: __('Add highlighted text...', 'medium-blocks'),
                        style: {
                            backgroundColor: attributes.highlightColor,
                            color: attributes.textColor
                        }
                    })
                );
            }
        },

        'medium-blocks/large-quote': {
            edit: function(props) {
                const { attributes, setAttributes } = props;
                return h(Fragment, {},
                    h(InspectorControls, {},
                        h(PanelBody, { title: __('Quote Settings', 'medium-blocks') },
                            h(SelectControl, {
                                label: __('Quote Size', 'medium-blocks'),
                                value: attributes.size,
                                options: [
                                    { label: __('Small', 'medium-blocks'), value: 'small' },
                                    { label: __('Medium', 'medium-blocks'), value: 'medium' },
                                    { label: __('Large', 'medium-blocks'), value: 'large' },
                                    { label: __('Extra Large', 'medium-blocks'), value: 'xl' }
                                ],
                                onChange: (size) => setAttributes({ size })
                            })
                        )
                    ),
                    h('blockquote', { className: 'wp-block-medium-blocks-large-quote' },
                        h(RichText, {
                            tagName: 'p',
                            value: attributes.content,
                            onChange: (content) => setAttributes({ content }),
                            placeholder: __('Add quote text...', 'medium-blocks')
                        }),
                        h(RichText, {
                            tagName: 'cite',
                            value: attributes.citation,
                            onChange: (citation) => setAttributes({ citation }),
                            placeholder: __('Add citation...', 'medium-blocks')
                        })
                    )
                );
            }
        },

        'medium-blocks/rich-text': {
            edit: function(props) {
                const { attributes, setAttributes } = props;
                return h(Fragment, {},
                    h(InspectorControls, {},
                        h(PanelBody, { title: __('Typography Settings', 'medium-blocks') },
                            h(SelectControl, {
                                label: __('Text Alignment', 'medium-blocks'),
                                value: attributes.textAlign,
                                options: [
                                    { label: __('Left', 'medium-blocks'), value: 'left' },
                                    { label: __('Center', 'medium-blocks'), value: 'center' },
                                    { label: __('Right', 'medium-blocks'), value: 'right' }
                                ],
                                onChange: (textAlign) => setAttributes({ textAlign })
                            })
                        )
                    ),
                    h(RichText, {
                        tagName: 'div',
                        value: attributes.content,
                        onChange: (content) => setAttributes({ content }),
                        placeholder: __('Start writing your rich text content...', 'medium-blocks'),
                        style: {
                            textAlign: attributes.textAlign,
                            fontSize: attributes.fontSize ? attributes.fontSize + 'px' : undefined,
                            fontFamily: attributes.fontFamily || undefined,
                            backgroundColor: attributes.backgroundColor || undefined,
                            color: attributes.textColor || undefined
                        }
                    })
                );
            }
        }
    };

    // Register blocks directly (avoiding unregister/re-register pattern)
    wp.domReady(function() {
        Object.keys(blocks).forEach(function(blockName) {
            // Check if block is already registered
            const existingBlock = wp.blocks.getBlockType(blockName);
            if (!existingBlock) {
                // Register the block with all its settings
                wp.blocks.registerBlockType(blockName, {
                    title: getBlockTitle(blockName),
                    icon: getBlockIcon(blockName),
                    category: 'medium-blocks',
                    attributes: getBlockAttributes(blockName),
                    supports: getBlockSupports(blockName),
                    edit: blocks[blockName].edit,
                    save: function() { return null; } // Server-side rendering
                });
                console.log('Medium Blocks: Registered', blockName);
            } else {
                console.log('Medium Blocks: Block already exists:', blockName);
            }
        });

        console.log('Medium Blocks: Editor components loaded');
    });

    // Helper functions for block registration
    function getBlockTitle(blockName) {
        const titles = {
            'medium-blocks/highlight-text': __('Highlight Text', 'medium-blocks'),
            'medium-blocks/large-quote': __('Large Quote', 'medium-blocks'),
            'medium-blocks/rich-text': __('Medium Rich Text', 'medium-blocks')
        };
        return titles[blockName] || __('Medium Block', 'medium-blocks');
    }

    function getBlockIcon(blockName) {
        const icons = {
            'medium-blocks/highlight-text': 'editor-textcolor',
            'medium-blocks/large-quote': 'format-quote',
            'medium-blocks/rich-text': 'editor-paragraph'
        };
        return icons[blockName] || 'edit';
    }

    function getBlockAttributes(blockName) {
        const attributes = {
            'medium-blocks/highlight-text': {
                content: { type: 'string', default: '' },
                highlightColor: { type: 'string', default: '#ffeb3b' },
                textColor: { type: 'string', default: '' }
            },
            'medium-blocks/large-quote': {
                content: { type: 'string', default: '' },
                citation: { type: 'string', default: '' },
                size: { type: 'string', default: 'large' }
            },
            'medium-blocks/rich-text': {
                content: { type: 'string', default: '' },
                textAlign: { type: 'string', default: 'left' },
                fontSize: { type: 'number' },
                fontFamily: { type: 'string' },
                backgroundColor: { type: 'string' },
                textColor: { type: 'string' }
            }
        };
        return attributes[blockName] || { content: { type: 'string', default: '' } };
    }

    function getBlockSupports(blockName) {
        const supports = {
            'medium-blocks/highlight-text': {
                html: false,
                align: false
            },
            'medium-blocks/large-quote': {
                html: false,
                align: ['wide', 'full']
            },
            'medium-blocks/rich-text': {
                html: false,
                align: true,
                anchor: true,
                className: true,
                color: {
                    background: true,
                    text: true
                },
                typography: {
                    fontSize: true,
                    lineHeight: true
                }
            }
        };
        return supports[blockName] || { html: false };
    }

})();