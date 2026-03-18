<?php

class ParcoursupPlugin_Crud_Student_To_Campaign
{
    public static function getTableName()
    {
        return 'student_to_campaign';
    }

    public static function tableExists()
    {
        global $wpdb;

        $table = self::getTableName();
        $sql = $wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table));

        return (string) $wpdb->get_var($sql) === $table;
    }

    public static function getAllDetailed()
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = "SELECT stc.*, s.`lname_student`, s.`fname_student`, s.`email_student`, c.`name_campaign`
            FROM `student_to_campaign` stc
            LEFT JOIN `student` s ON s.`id_student` = stc.`id_student`
            LEFT JOIN `campaign` c ON c.`id_campaign` = stc.`id_campaign`
            ORDER BY stc.`date_add` DESC";
        $rows = $wpdb->get_results($sql, ARRAY_A);

        return is_array($rows) ? $rows : array();
    }

    public static function getById($id_student_to_campaign)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = $wpdb->prepare('SELECT * FROM `student_to_campaign` WHERE `id_student_to_campaign` = %s LIMIT 1', (string) $id_student_to_campaign);
        $row = $wpdb->get_row($sql, ARRAY_A);

        return is_array($row) ? $row : array();
    }

    public static function getByStudentAndCampaign($id_student, $id_campaign)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = $wpdb->prepare(
            'SELECT * FROM `student_to_campaign` WHERE `id_student` = %s AND `id_campaign` = %s LIMIT 1',
            (string) $id_student,
            (string) $id_campaign
        );
        $row = $wpdb->get_row($sql, ARRAY_A);

        return is_array($row) ? $row : array();
    }

    public static function save($data = null)
    {
        global $wpdb;

        if (!self::tableExists() || !is_array($data)) {
            return false;
        }

        $id_student_to_campaign = isset($data['id_student_to_campaign']) ? trim((string) $data['id_student_to_campaign']) : '';
        $id_student = isset($data['id_student']) ? sanitize_text_field($data['id_student']) : '';
        $id_campaign = isset($data['id_campaign']) ? sanitize_text_field($data['id_campaign']) : '';
        $num_candidate = isset($data['num_candidate']) && $data['num_candidate'] !== '' ? (int) $data['num_candidate'] : self::generateCandidateNumber();
        $status_candidate = isset($data['status_candidate']) ? sanitize_text_field($data['status_candidate']) : 'pending';
        $date_add = current_time('mysql');

        if ($id_student === '' || $id_campaign === '') {
            return false;
        }

        $existing_same = self::getByStudentAndCampaign($id_student, $id_campaign);
        if (!empty($existing_same) && (!isset($existing_same['id_student_to_campaign']) || $existing_same['id_student_to_campaign'] !== $id_student_to_campaign)) {
            return false;
        }

        if ($id_student_to_campaign !== '' && !empty(self::getById($id_student_to_campaign))) {
            $updated = $wpdb->update(
                'student_to_campaign',
                array(
                    'id_student' => $id_student,
                    'id_campaign' => $id_campaign,
                    'num_candidate' => $num_candidate,
                    'status_candidate' => $status_candidate,
                ),
                array('id_student_to_campaign' => $id_student_to_campaign),
                array('%s', '%s', '%d', '%s'),
                array('%s')
            );

            return $updated !== false;
        }

        $inserted = $wpdb->insert(
            'student_to_campaign',
            array(
                'id_student_to_campaign' => self::generateId(),
                'id_student' => $id_student,
                'id_campaign' => $id_campaign,
                'num_candidate' => $num_candidate,
                'status_candidate' => $status_candidate,
                'date_add' => $date_add,
            ),
            array('%s', '%s', '%s', '%d', '%s', '%s')
        );

        return $inserted !== false;
    }

    public static function delete($id_student_to_campaign)
    {
        global $wpdb;

        if (!self::tableExists() || $id_student_to_campaign === '') {
            return false;
        }

        if (class_exists('ParcoursupPlugin_Crud_Student_Choice') && ParcoursupPlugin_Crud_Student_Choice::countByStudentToCampaign($id_student_to_campaign) > 0) {
            return false;
        }

        $deleted = $wpdb->delete('student_to_campaign', array('id_student_to_campaign' => (string) $id_student_to_campaign), array('%s'));

        return $deleted !== false;
    }

    public static function deleteByCampaign($id_campaign)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return false;
        }

        $rows = $wpdb->get_col($wpdb->prepare('SELECT `id_student_to_campaign` FROM `student_to_campaign` WHERE `id_campaign` = %s', (string) $id_campaign));
        foreach ((array) $rows as $id_student_to_campaign) {
            self::delete($id_student_to_campaign);
        }

        return true;
    }

    public static function countByStudent($id_student)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return 0;
        }

        $sql = $wpdb->prepare('SELECT COUNT(*) FROM `student_to_campaign` WHERE `id_student` = %s', (string) $id_student);

        return (int) $wpdb->get_var($sql);
    }

    public static function getActiveCampaignForStudent($id_student)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $now = current_time('mysql');
        $sql = $wpdb->prepare(
            "SELECT stc.*, c.`name_campaign`, c.`desc_campaign`, c.`startdate`, c.`end_date`
            FROM `student_to_campaign` stc
            INNER JOIN `campaign` c ON c.`id_campaign` = stc.`id_campaign`
            WHERE stc.`id_student` = %s
            AND c.`isactivated` = 1
            AND (c.`startdate` IS NULL OR c.`startdate` <= %s)
            AND (c.`end_date` IS NULL OR c.`end_date` >= %s)
            ORDER BY c.`startdate` ASC, stc.`date_add` ASC
            LIMIT 1",
            (string) $id_student,
            $now,
            $now
        );
        $row = $wpdb->get_row($sql, ARRAY_A);

        return is_array($row) ? $row : array();
    }

    private static function generateId()
    {
        return 'REL-' . gmdate('YmdHis') . '-' . wp_rand(1000, 9999);
    }

    private static function generateCandidateNumber()
    {
        return (int) (gmdate('His') . wp_rand(10, 99));
    }
}
