<?php

class ParcoursupPlugin_Crud_Choice
{
    public static function getTableName()
    {
        return 'choice';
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

        $sql = 'SELECT * FROM `choice` ORDER BY `name_choice` ASC';
        $rows = $wpdb->get_results($sql, ARRAY_A);

        return is_array($rows) ? $rows : array();
    }

    public static function getActiveByCampaign($id_campaign)
    {
        global $wpdb;

        if (!self::tableExists() || !class_exists('ParcoursupPlugin_Crud_Campaign_Choice')) {
            return array();
        }

        $sql = $wpdb->prepare(
            "SELECT c.*
            FROM `choice` c
            INNER JOIN `Asso_4` a ON a.`id_choice` = c.`id_choice`
            WHERE a.`id_campaign` = %s
            AND c.`isactivated` = 1
            AND c.`isarchived` = 0
            ORDER BY c.`name_choice` ASC",
            (string) $id_campaign
        );
        $rows = $wpdb->get_results($sql, ARRAY_A);

        return is_array($rows) ? $rows : array();
    }

    public static function getById($id_choice)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = $wpdb->prepare('SELECT * FROM `choice` WHERE `id_choice` = %s LIMIT 1', (string) $id_choice);
        $row = $wpdb->get_row($sql, ARRAY_A);

        return is_array($row) ? $row : array();
    }

    public static function save($data = null)
    {
        global $wpdb;

        if (!self::tableExists() || !is_array($data)) {
            return false;
        }

        $id_choice = isset($data['id_choice']) ? trim((string) $data['id_choice']) : '';
        $name_choice = isset($data['name_choice']) ? sanitize_text_field($data['name_choice']) : '';
        $desc_choice = isset($data['desc_choice']) ? sanitize_textarea_field($data['desc_choice']) : '';
        $isactivated = !empty($data['isactivated']) ? 1 : 0;
        $isarchived = !empty($data['isarchived']) ? 1 : 0;
        $campaign_ids = isset($data['campaign_ids']) && is_array($data['campaign_ids']) ? array_values(array_filter(array_map('sanitize_text_field', $data['campaign_ids']))) : array();
        $now = current_time('mysql');

        if ($name_choice === '') {
            return false;
        }

        if ($id_choice !== '' && !empty(self::getById($id_choice))) {
            $updated = $wpdb->update(
                'choice',
                array(
                    'name_choice' => $name_choice,
                    'desc_choice' => $desc_choice,
                    'updated_at' => $now,
                    'isactivated' => $isactivated,
                    'isarchived' => $isarchived,
                ),
                array('id_choice' => $id_choice),
                array('%s', '%s', '%s', '%d', '%d'),
                array('%s')
            );
            if ($updated === false) {
                return false;
            }

            if (class_exists('ParcoursupPlugin_Crud_Campaign_Choice')) {
                ParcoursupPlugin_Crud_Campaign_Choice::syncChoiceCampaigns($id_choice, $campaign_ids);
            }

            return true;
        }

        $id_choice = self::generateId();
        $inserted = $wpdb->insert(
            'choice',
            array(
                'id_choice' => $id_choice,
                'name_choice' => $name_choice,
                'desc_choice' => $desc_choice,
                'created_at' => $now,
                'updated_at' => $now,
                'isactivated' => $isactivated,
                'isarchived' => $isarchived,
            ),
            array('%s', '%s', '%s', '%s', '%s', '%d', '%d')
        );

        if ($inserted === false) {
            return false;
        }

        if (class_exists('ParcoursupPlugin_Crud_Campaign_Choice')) {
            ParcoursupPlugin_Crud_Campaign_Choice::syncChoiceCampaigns($id_choice, $campaign_ids);
        }

        return true;
    }

    public static function delete($id_choice)
    {
        global $wpdb;

        if (!self::tableExists() || $id_choice === '') {
            return false;
        }

        if (class_exists('ParcoursupPlugin_Crud_Student_Choice') && ParcoursupPlugin_Crud_Student_Choice::countByChoice($id_choice) > 0) {
            return false;
        }

        if (class_exists('ParcoursupPlugin_Crud_Campaign_Choice')) {
            ParcoursupPlugin_Crud_Campaign_Choice::deleteByChoice($id_choice);
        }

        $deleted = $wpdb->delete('choice', array('id_choice' => (string) $id_choice), array('%s'));

        return $deleted !== false;
    }

    private static function generateId()
    {
        return 'CHO-' . gmdate('YmdHis') . '-' . wp_rand(1000, 9999);
    }
}