<?php

class ParcoursupPlugin_Crud_Campaign_Choice
{
    public static function getTableName()
    {
        return 'asso_4';
    }

    public static function tableExists()
    {
        global $wpdb;

        $table = self::getTableName();
        $sql = $wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table));

        return (string) $wpdb->get_var($sql) === $table;
    }

    public static function getCampaignIdsByChoice($id_choice)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = $wpdb->prepare('SELECT `id_campaign` FROM `Asso_4` WHERE `id_choice` = %s ORDER BY `id_campaign` ASC', (string) $id_choice);
        $rows = $wpdb->get_col($sql);

        return is_array($rows) ? $rows : array();
    }

    public static function syncChoiceCampaigns($id_choice, $campaign_ids = array())
    {
        global $wpdb;

        if (!self::tableExists() || $id_choice === '') {
            return false;
        }

        $wpdb->delete('Asso_4', array('id_choice' => (string) $id_choice), array('%s'));

        foreach ((array) $campaign_ids as $id_campaign) {
            $wpdb->insert(
                'Asso_4',
                array(
                    'id_campaign' => (string) $id_campaign,
                    'id_choice' => (string) $id_choice,
                ),
                array('%s', '%s')
            );
        }

        return true;
    }

    public static function deleteByCampaign($id_campaign)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return false;
        }

        $wpdb->delete('Asso_4', array('id_campaign' => (string) $id_campaign), array('%s'));

        return true;
    }

    public static function deleteByChoice($id_choice)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return false;
        }

        $wpdb->delete('Asso_4', array('id_choice' => (string) $id_choice), array('%s'));

        return true;
    }
}