<?php
/**
 * Autoloader for Medium Blocks plugin
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class MediumBlocksAutoloader {

    /**
     * Register the autoloader
     */
    public static function register() {
        spl_autoload_register(array(__CLASS__, 'autoload'));
    }

    /**
     * Autoload classes
     */
    public static function autoload($class_name) {
        // Only autoload our classes
        if (strpos($class_name, 'MediumBlocks') !== 0) {
            return;
        }

        // Convert class name to file name (handle both underscore and camelCase)
        $class_name = str_replace('_', '', $class_name);
        $file_name = 'class-' . strtolower(preg_replace('/([a-z])([A-Z])/', '$1-$2', $class_name)) . '.php';
        $file_path = MEDIUM_BLOCKS_PLUGIN_DIR . 'includes/' . $file_name;

        if (file_exists($file_path)) {
            require_once $file_path;
        }
    }
}