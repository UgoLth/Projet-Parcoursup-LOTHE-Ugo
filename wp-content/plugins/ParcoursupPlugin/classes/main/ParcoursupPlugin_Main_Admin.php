<?php

class ParcoursupPlugin_Main_Admin
{
    public function __construct()
    {
        add_action('admin_menu', array($this, 'menu'), -1);
        add_action('admin_enqueue_scripts', array($this, 'assets'), 999);
    }

    public function menu()
    {
        add_menu_page(
            __('ParcoursupPlugin'),
            __('ParcoursupPlugin'),
            'administrator',
            'parcoursupplugin_campaigns',
            array($this, 'campaigns'),
            '',
            602
        );

        add_submenu_page('parcoursupplugin_campaigns', __('Campagnes'), __('Campagnes'), 'administrator', 'parcoursupplugin_campaigns', array($this, 'campaigns'));
        add_submenu_page('parcoursupplugin_campaigns', __('Choix'), __('Choix'), 'administrator', 'parcoursupplugin_choices', array($this, 'choices'));
        add_submenu_page('parcoursupplugin_campaigns', __('Etudiants'), __('Etudiants'), 'administrator', 'parcoursupplugin_students', array($this, 'students'));
        add_submenu_page('parcoursupplugin_campaigns', __('Affectations'), __('Affectations'), 'administrator', 'parcoursupplugin_assignments', array($this, 'assignments'));
        add_submenu_page('parcoursupplugin_campaigns', __('Reponses'), __('Reponses'), 'administrator', 'parcoursupplugin_responses', array($this, 'responses'));
    }

    public function assets($hook)
    {
        if (strpos((string) $hook, 'parcoursupplugin') === false) {
            return;
        }

        $style_rel = PARCOURSUPPLUGIN_PLUGIN_NAME . '/assets/css/ParcoursupPlugin_Admin.css';
        $style_file = PARCOURSUPPLUGIN_DIR . '/assets/css/ParcoursupPlugin_Admin.css';
        $style_ver = file_exists($style_file) ? (string) filemtime($style_file) : PARCOURSUPPLUGIN_VERSION;
        wp_enqueue_style('parcoursupplugin-admin', plugins_url($style_rel), array(), $style_ver);

        $script_rel = PARCOURSUPPLUGIN_PLUGIN_NAME . '/assets/js/ParcoursupPlugin_Admin.js';
        $script_file = PARCOURSUPPLUGIN_DIR . '/assets/js/ParcoursupPlugin_Admin.js';
        $script_ver = file_exists($script_file) ? (string) filemtime($script_file) : PARCOURSUPPLUGIN_VERSION;
        wp_enqueue_script('parcoursupplugin-admin', plugins_url($script_rel), array('jquery'), $script_ver, true);
    }

    public function campaigns()
    {
        ParcoursupPlugin_Admin_Campaigns::display();
    }

    public function choices()
    {
        ParcoursupPlugin_Admin_Choices::display();
    }

    public function students()
    {
        ParcoursupPlugin_Admin_Students::display();
    }

    public function assignments()
    {
        ParcoursupPlugin_Admin_Assignments::display();
    }

    public function responses()
    {
        ParcoursupPlugin_Admin_Responses::display();
    }
}