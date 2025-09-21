/**
 * Hide Core Blocks Script for Medium Blocks
 * Uses CSS to hide blocks instead of unregistering them
 */

wp.domReady(function() {
    // Get allowed blocks from localized script
    const allowedBlocks = mediumBlocksSettings.allowedBlocks || [];

    function hideUnallowedBlocks() {
        // Create CSS rules to hide blocks not in allowed list
        const registeredBlocks = wp.blocks.getBlockTypes();
        const hiddenBlocks = [];

        registeredBlocks.forEach(function(block) {
            if (!allowedBlocks.includes(block.name)) {
                hiddenBlocks.push('.block-editor-inserter__menu .editor-block-list-item-' + block.name.replace('/', '-'));
                hiddenBlocks.push('.block-editor-inserter__main-area .editor-block-list-item-' + block.name.replace('/', '-'));
                hiddenBlocks.push('.block-editor-inserter__results .editor-block-list-item-' + block.name.replace('/', '-'));
            }
        });

        if (hiddenBlocks.length > 0) {
            // Remove existing stylesheet if it exists
            const existingStyle = document.getElementById('medium-blocks-hide-style');
            if (existingStyle) {
                existingStyle.remove();
            }

            // Create new stylesheet
            const style = document.createElement('style');
            style.id = 'medium-blocks-hide-style';
            style.textContent = hiddenBlocks.join(', ') + ' { display: none !important; }';
            document.head.appendChild(style);
        }

        console.log('Medium Blocks: Hidden non-allowed blocks, keeping:', allowedBlocks);
    }

    // Initial hide
    hideUnallowedBlocks();

    // Monitor for changes in the block inserter
    const observer = new MutationObserver(hideUnallowedBlocks);
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
});