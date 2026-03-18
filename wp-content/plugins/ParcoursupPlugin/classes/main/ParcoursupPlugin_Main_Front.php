<?php

class ParcoursupPlugin_Main_Front
{
    public function __construct()
    {
        add_action('init', array($this, 'bootSession'), 0);
        add_action('wp_enqueue_scripts', array($this, 'assets'), 999);
    }

    public function bootSession()
    {
        if (!session_id()) {
            session_start();
        }
    }

    public function assets()
    {
        $style_rel = PARCOURSUPPLUGIN_PLUGIN_NAME . '/assets/css/ParcoursupPlugin_Front.css';
        $style_file = PARCOURSUPPLUGIN_DIR . '/assets/css/ParcoursupPlugin_Front.css';
        $style_ver = file_exists($style_file) ? (string) filemtime($style_file) : PARCOURSUPPLUGIN_VERSION;
        wp_enqueue_style('parcoursupplugin-front', plugins_url($style_rel), array(), $style_ver);

        $script_rel = PARCOURSUPPLUGIN_PLUGIN_NAME . '/assets/js/ParcoursupPlugin_Front.js';
        $script_file = PARCOURSUPPLUGIN_DIR . '/assets/js/ParcoursupPlugin_Front.js';
        $script_ver = file_exists($script_file) ? (string) filemtime($script_file) : PARCOURSUPPLUGIN_VERSION;
        wp_enqueue_script('parcoursupplugin-front', plugins_url($script_rel), array('jquery'), $script_ver, true);
        wp_localize_script('parcoursupplugin-front', 'parcoursupplugin_front', array(
            'need_all_choices' => 'Merci de selectionner 3 choix distincts.',
            'password_mismatch' => 'Les mots de passe ne correspondent pas.',
        ));
    }
}