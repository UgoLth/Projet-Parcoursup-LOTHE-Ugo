<?php

add_action('admin_post_parcoursupplugin_save_campaign', array('ParcoursupPlugin_Actions_Admin_Index', 'save_campaign'));
add_action('admin_post_parcoursupplugin_delete_campaign', array('ParcoursupPlugin_Actions_Admin_Index', 'delete_campaign'));
add_action('admin_post_parcoursupplugin_save_choice', array('ParcoursupPlugin_Actions_Admin_Index', 'save_choice'));
add_action('admin_post_parcoursupplugin_delete_choice', array('ParcoursupPlugin_Actions_Admin_Index', 'delete_choice'));
add_action('admin_post_parcoursupplugin_save_student', array('ParcoursupPlugin_Actions_Admin_Index', 'save_student'));
add_action('admin_post_parcoursupplugin_delete_student', array('ParcoursupPlugin_Actions_Admin_Index', 'delete_student'));
add_action('admin_post_parcoursupplugin_save_assignment', array('ParcoursupPlugin_Actions_Admin_Index', 'save_assignment'));
add_action('admin_post_parcoursupplugin_delete_assignment', array('ParcoursupPlugin_Actions_Admin_Index', 'delete_assignment'));
add_action('admin_post_parcoursupplugin_export_campaign_csv', array('ParcoursupPlugin_Actions_Admin_Index', 'export_campaign_csv'));

class ParcoursupPlugin_Actions_Admin_Index
{
    public static function save_campaign()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_save_campaign');

        $saved = ParcoursupPlugin_Crud_Campaign::save($_POST);
        self::redirect('parcoursupplugin_campaigns', $saved ? 'saved' : 'error');
    }

    public static function delete_campaign()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_delete_campaign');

        $id_campaign = isset($_GET['id_campaign']) ? sanitize_text_field($_GET['id_campaign']) : '';
        $deleted = ParcoursupPlugin_Crud_Campaign::delete($id_campaign);
        self::redirect('parcoursupplugin_campaigns', $deleted ? 'deleted' : 'error');
    }

    public static function save_choice()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_save_choice');

        $saved = ParcoursupPlugin_Crud_Choice::save($_POST);
        self::redirect('parcoursupplugin_choices', $saved ? 'saved' : 'error');
    }

    public static function delete_choice()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_delete_choice');

        $id_choice = isset($_GET['id_choice']) ? sanitize_text_field($_GET['id_choice']) : '';
        $deleted = ParcoursupPlugin_Crud_Choice::delete($id_choice);
        self::redirect('parcoursupplugin_choices', $deleted ? 'deleted' : 'error');
    }

    public static function save_student()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_save_student');

        $saved = ParcoursupPlugin_Crud_Student::save($_POST);
        self::redirect('parcoursupplugin_students', $saved ? 'saved' : 'error');
    }

    public static function delete_student()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_delete_student');

        $id_student = isset($_GET['id_student']) ? sanitize_text_field($_GET['id_student']) : '';
        $deleted = ParcoursupPlugin_Crud_Student::delete($id_student);
        self::redirect('parcoursupplugin_students', $deleted ? 'deleted' : 'error');
    }

    public static function save_assignment()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_save_assignment');

        $saved = ParcoursupPlugin_Crud_Student_To_Campaign::save($_POST);
        self::redirect('parcoursupplugin_assignments', $saved ? 'saved' : 'error');
    }

    public static function delete_assignment()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_delete_assignment');

        $id_student_to_campaign = isset($_GET['id_student_to_campaign']) ? sanitize_text_field($_GET['id_student_to_campaign']) : '';
        $deleted = ParcoursupPlugin_Crud_Student_To_Campaign::delete($id_student_to_campaign);
        self::redirect('parcoursupplugin_assignments', $deleted ? 'deleted' : 'error');
    }

    public static function export_campaign_csv()
    {
        self::guard();
        check_admin_referer('parcoursupplugin_export_campaign_csv');

        $id_campaign = isset($_GET['id_campaign']) ? sanitize_text_field($_GET['id_campaign']) : '';
        if ($id_campaign === '') {
            self::redirect('parcoursupplugin_responses', 'error');
        }

        $rows = ParcoursupPlugin_Crud_Student_Choice::getExportRows($id_campaign);
        $campaign = ParcoursupPlugin_Crud_Campaign::getById($id_campaign);
        $filename = 'parcoursup_' . ($campaign && isset($campaign['name_campaign']) ? sanitize_title($campaign['name_campaign']) : 'campaign') . '_' . gmdate('Ymd_His') . '.csv';

        nocache_headers();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('X-Content-Type-Options: nosniff');

        $out = fopen('php://output', 'w');
        if ($out === false) {
            wp_die('Cannot open output stream', '', array('response' => 500));
        }

        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, array('student', 'email', 'campaign', 'num_candidate', 'status_candidate', 'choice_1', 'choice_2', 'choice_3', 'date_add'));

        foreach ($rows as $row) {
            fputcsv($out, array(
                isset($row['student']) ? $row['student'] : '',
                isset($row['email']) ? $row['email'] : '',
                isset($row['campaign']) ? $row['campaign'] : '',
                isset($row['num_candidate']) ? $row['num_candidate'] : '',
                isset($row['status_candidate']) ? $row['status_candidate'] : '',
                isset($row['choice_1']) ? $row['choice_1'] : '',
                isset($row['choice_2']) ? $row['choice_2'] : '',
                isset($row['choice_3']) ? $row['choice_3'] : '',
                isset($row['date_add']) ? $row['date_add'] : '',
            ));
        }

        fclose($out);
        exit;
    }

    private static function guard()
    {
        if (!current_user_can('administrator')) {
            wp_die('Not allowed', '', array('response' => 403));
        }
    }

    private static function redirect($page, $status)
    {
        $url = add_query_arg(
            array(
                'page' => $page,
                'pps_status' => $status,
            ),
            admin_url('admin.php')
        );
        wp_safe_redirect($url);
        exit;
    }
}