<?php
/**
 * Plugin Name: ParcoursupPlugin
 * Version: 1.0.0
 * Author: Codex
 * Description: Gestion simple d'une campagne de voeux type Parcoursup.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('PARCOURSUPPLUGIN_BASENAME')) {
    define('PARCOURSUPPLUGIN_VERSION', '1.0.0');
    define('PARCOURSUPPLUGIN_FILE', __FILE__);
    define('PARCOURSUPPLUGIN_DIR', dirname(PARCOURSUPPLUGIN_FILE));
    define('PARCOURSUPPLUGIN_BASENAME', pathinfo(PARCOURSUPPLUGIN_FILE, PATHINFO_FILENAME));
    define('PARCOURSUPPLUGIN_PLUGIN_NAME', basename(dirname(PARCOURSUPPLUGIN_FILE)));

    foreach (glob(PARCOURSUPPLUGIN_DIR . '/classes/*/*.php') as $filename) {
        if (!@require_once $filename) {
            throw new Exception(sprintf(__('Failed to include %s'), $filename));
        }
    }

    add_action('init', function () {
        if (!session_id()) {
            session_start();
        }
    }, 0);

    register_activation_hook(PARCOURSUPPLUGIN_FILE, function () {
        $install = new ParcoursupPlugin_Install_Index();
        $install->setup();
    });

    if (is_admin()) {
        new ParcoursupPlugin_Main_Admin();
    } else {
        new ParcoursupPlugin_Main_Front();
    }
}