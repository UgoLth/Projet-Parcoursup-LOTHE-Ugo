<?php

class ParcoursupPlugin_Crud_Student_Choice
{
    public static function getTableName()
    {
        return 'student_choice';
    }

    public static function tableExists()
    {
        global $wpdb;

        $table = self::getTableName();
        $sql = $wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table));

        return (string) $wpdb->get_var($sql) === $table;
    }

    public static function getByStudentToCampaign($id_student_to_campaign)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = $wpdb->prepare(
            "SELECT sc.*, c.`name_choice`
            FROM `student_choice` sc
            LEFT JOIN `choice` c ON c.`id_choice` = sc.`id_choice`
            WHERE sc.`id_student_to_campaign` = %s
            ORDER BY sc.`choice_order` ASC",
            (string) $id_student_to_campaign
        );
        $rows = $wpdb->get_results($sql, ARRAY_A);

        return is_array($rows) ? $rows : array();
    }

    public static function countByStudentToCampaign($id_student_to_campaign)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return 0;
        }

        $sql = $wpdb->prepare('SELECT COUNT(*) FROM `student_choice` WHERE `id_student_to_campaign` = %s', (string) $id_student_to_campaign);

        return (int) $wpdb->get_var($sql);
    }

    public static function countByChoice($id_choice)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return 0;
        }

        $sql = $wpdb->prepare('SELECT COUNT(*) FROM `student_choice` WHERE `id_choice` = %s', (string) $id_choice);

        return (int) $wpdb->get_var($sql);
    }

    public static function countByCampaign($id_campaign)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return 0;
        }

        $sql = $wpdb->prepare(
            "SELECT COUNT(*)
            FROM `student_choice` sc
            INNER JOIN `student_to_campaign` stc ON stc.`id_student_to_campaign` = sc.`id_student_to_campaign`
            WHERE stc.`id_campaign` = %s",
            (string) $id_campaign
        );

        return (int) $wpdb->get_var($sql);
    }

    public static function saveOrderedChoices($id_student_to_campaign, $choice_ids = array())
    {
        global $wpdb;

        if (!self::tableExists() || $id_student_to_campaign === '') {
            return false;
        }

        $choice_ids = array_values(array_filter(array_map('sanitize_text_field', (array) $choice_ids)));
        if (count($choice_ids) !== 3 || count(array_unique($choice_ids)) !== 3) {
            return false;
        }

        if (self::countByStudentToCampaign($id_student_to_campaign) > 0) {
            return false;
        }

        $assignment = ParcoursupPlugin_Crud_Student_To_Campaign::getById($id_student_to_campaign);
        if (empty($assignment) || !isset($assignment['id_campaign'])) {
            return false;
        }

        $allowed_choice_ids = array();
        foreach ((array) ParcoursupPlugin_Crud_Choice::getActiveByCampaign($assignment['id_campaign']) as $choice) {
            if (isset($choice['id_choice'])) {
                $allowed_choice_ids[] = (string) $choice['id_choice'];
            }
        }

        foreach ($choice_ids as $choice_id) {
            if (!in_array($choice_id, $allowed_choice_ids, true)) {
                return false;
            }
        }

        $now = current_time('mysql');
        foreach ($choice_ids as $index => $choice_id) {
            $inserted = $wpdb->insert(
                'student_choice',
                array(
                    'id_student_choice' => self::generateId(),
                    'id_student_to_campaign' => $id_student_to_campaign,
                    'id_choice' => $choice_id,
                    'choice_order' => $index + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ),
                array('%s', '%s', '%s', '%d', '%s', '%s')
            );
            if ($inserted === false) {
                return false;
            }
        }

        return true;
    }

    public static function getGroupedByCampaign($id_campaign = '')
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $where = '';
        if ($id_campaign !== '') {
            $where = $wpdb->prepare('WHERE stc.`id_campaign` = %s', (string) $id_campaign);
        }

        $sql = "SELECT stc.`id_student_to_campaign`, stc.`id_campaign`, stc.`num_candidate`, stc.`status_candidate`, stc.`date_add`,
            s.`lname_student`, s.`fname_student`, s.`email_student`,
            c.`name_campaign`,
            sc.`choice_order`, ch.`name_choice`
            FROM `student_to_campaign` stc
            INNER JOIN `student` s ON s.`id_student` = stc.`id_student`
            INNER JOIN `campaign` c ON c.`id_campaign` = stc.`id_campaign`
            LEFT JOIN `student_choice` sc ON sc.`id_student_to_campaign` = stc.`id_student_to_campaign`
            LEFT JOIN `choice` ch ON ch.`id_choice` = sc.`id_choice`
            {$where}
            ORDER BY stc.`date_add` DESC, sc.`choice_order` ASC";
        $rows = $wpdb->get_results($sql, ARRAY_A);

        if (!is_array($rows)) {
            return array();
        }

        $grouped = array();
        foreach ($rows as $row) {
            $group_key = isset($row['id_student_to_campaign']) ? (string) $row['id_student_to_campaign'] : '';
            if ($group_key === '') {
                continue;
            }

            if (!isset($grouped[$group_key])) {
                $grouped[$group_key] = array(
                    'id_student_to_campaign' => $group_key,
                    'campaign' => isset($row['name_campaign']) ? (string) $row['name_campaign'] : '',
                    'student' => trim(((isset($row['fname_student']) ? (string) $row['fname_student'] : '') . ' ' . (isset($row['lname_student']) ? (string) $row['lname_student'] : ''))),
                    'email' => isset($row['email_student']) ? (string) $row['email_student'] : '',
                    'num_candidate' => isset($row['num_candidate']) ? (string) $row['num_candidate'] : '',
                    'status_candidate' => isset($row['status_candidate']) ? (string) $row['status_candidate'] : '',
                    'date_add' => isset($row['date_add']) ? (string) $row['date_add'] : '',
                    'choice_1' => '',
                    'choice_2' => '',
                    'choice_3' => '',
                );
            }

            $order = isset($row['choice_order']) ? (int) $row['choice_order'] : 0;
            if ($order >= 1 && $order <= 3) {
                $grouped[$group_key]['choice_' . $order] = isset($row['name_choice']) ? (string) $row['name_choice'] : '';
            }
        }

        return array_values($grouped);
    }

    public static function getExportRows($id_campaign)
    {
        return self::getGroupedByCampaign($id_campaign);
    }

    private static function generateId()
    {
        return 'SC-' . gmdate('YmdHis') . '-' . wp_rand(1000, 9999);
    }
}