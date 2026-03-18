<?php

class ParcoursupPlugin_Crud_Campaign
{
    public static function getTableName()
    {
        return 'campaign';
    }

    public static function tableExists()
    {
        global $wpdb;

        $table = self::getTableName();
        $sql = $wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table));

        return (string) $wpdb->get_var($sql) === $table;
    }

    public static function getAll()
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = 'SELECT * FROM `campaign` ORDER BY `startdate` DESC, `name_campaign` ASC';
        $rows = $wpdb->get_results($sql, ARRAY_A);

        return is_array($rows) ? $rows : array();
    }

    public static function getById($id_campaign)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = $wpdb->prepare('SELECT * FROM `campaign` WHERE `id_campaign` = %s LIMIT 1', (string) $id_campaign);
        $row = $wpdb->get_row($sql, ARRAY_A);

        return is_array($row) ? $row : array();
    }

    public static function getCurrentActive()
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $now = current_time('mysql');
        $sql = $wpdb->prepare(
            "SELECT *
            FROM `campaign`
            WHERE `isactivated` = 1
            AND (`startdate` IS NULL OR `startdate` <= %s)
            AND (`end_date` IS NULL OR `end_date` >= %s)
            ORDER BY `startdate` ASC, `created_at` ASC, `name_campaign` ASC
            LIMIT 1",
            $now,
            $now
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

        $id_campaign = isset($data['id_campaign']) ? trim((string) $data['id_campaign']) : '';
        $name_campaign = isset($data['name_campaign']) ? sanitize_text_field($data['name_campaign']) : '';
        $desc_campaign = isset($data['desc_campaign']) ? sanitize_textarea_field($data['desc_campaign']) : '';
        $startdate = isset($data['startdate']) ? self::normalizeDate($data['startdate']) : '';
        $end_date = isset($data['end_date']) ? self::normalizeDate($data['end_date']) : '';
        $isactivated = !empty($data['isactivated']) ? 1 : 0;
        $now = current_time('mysql');

        if ($name_campaign === '') {
            return false;
        }

        if ($id_campaign !== '' && !empty(self::getById($id_campaign))) {
            $updated = $wpdb->update(
                'campaign',
                array(
                    'name_campaign' => $name_campaign,
                    'desc_campaign' => $desc_campaign,
                    'startdate' => $startdate,
                    'end_date' => $end_date,
                    'isactivated' => $isactivated,
                    'updated_at' => $now,
                ),
                array('id_campaign' => $id_campaign),
                array('%s', '%s', '%s', '%s', '%d', '%s'),
                array('%s')
            );

            return $updated !== false;
        }

        $inserted = $wpdb->insert(
            'campaign',
            array(
                'id_campaign' => self::generateId(),
                'name_campaign' => $name_campaign,
                'desc_campaign' => $desc_campaign,
                'startdate' => $startdate,
                'end_date' => $end_date,
                'isactivated' => $isactivated,
                'created_at' => $now,
                'updated_at' => $now,
            ),
            array('%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s')
        );

        return $inserted !== false;
    }

    public static function delete($id_campaign)
    {
        global $wpdb;

        if (!self::tableExists() || $id_campaign === '') {
            return false;
        }

        if (class_exists('ParcoursupPlugin_Crud_Student_Choice') && ParcoursupPlugin_Crud_Student_Choice::countByCampaign($id_campaign) > 0) {
            return false;
        }

        if (class_exists('ParcoursupPlugin_Crud_Campaign_Choice')) {
            ParcoursupPlugin_Crud_Campaign_Choice::deleteByCampaign($id_campaign);
        }

        if (class_exists('ParcoursupPlugin_Crud_Student_To_Campaign')) {
            ParcoursupPlugin_Crud_Student_To_Campaign::deleteByCampaign($id_campaign);
        }

        $deleted = $wpdb->delete('campaign', array('id_campaign' => (string) $id_campaign), array('%s'));

        return $deleted !== false;
    }

    public static function countResponses($id_campaign)
    {
        if (!class_exists('ParcoursupPlugin_Crud_Student_Choice')) {
            return 0;
        }

        return ParcoursupPlugin_Crud_Student_Choice::countByCampaign($id_campaign);
    }

    private static function generateId()
    {
        return 'CAM-' . gmdate('YmdHis') . '-' . wp_rand(1000, 9999);
    }

    private static function normalizeDate($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        return preg_replace('/T/', ' ', $value) . ':00';
    }
}
