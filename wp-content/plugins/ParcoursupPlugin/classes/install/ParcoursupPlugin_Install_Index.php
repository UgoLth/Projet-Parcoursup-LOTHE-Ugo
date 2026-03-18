<?php

class ParcoursupPlugin_Install_Index
{
    public function setup()
    {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $sql = array(
            "CREATE TABLE IF NOT EXISTS `student` (
                `id_student` VARCHAR(50) NOT NULL,
                `lname_student` VARCHAR(50) NOT NULL,
                `fname_student` VARCHAR(50) NOT NULL,
                `email_student` VARCHAR(100) NOT NULL,
                `password` VARCHAR(255) NOT NULL,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                `isactivated` TINYINT(1) NOT NULL DEFAULT 1,
                `isarchived` TINYINT(1) NOT NULL DEFAULT 0,
                PRIMARY KEY (`id_student`),
                UNIQUE KEY `uniq_email_student` (`email_student`)
            ) ENGINE=InnoDB {$charset_collate}",
            "CREATE TABLE IF NOT EXISTS `campaign` (
                `id_campaign` VARCHAR(50) NOT NULL,
                `name_campaign` VARCHAR(50) NOT NULL,
                `desc_campaign` VARCHAR(300) NULL,
                `startdate` DATETIME NULL,
                `end_date` DATETIME NULL,
                `isactivated` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                PRIMARY KEY (`id_campaign`)
            ) ENGINE=InnoDB {$charset_collate}",
            "CREATE TABLE IF NOT EXISTS `choice` (
                `id_choice` VARCHAR(50) NOT NULL,
                `name_choice` VARCHAR(125) NOT NULL,
                `desc_choice` VARCHAR(300) NULL,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                `isactivated` TINYINT(1) NOT NULL DEFAULT 1,
                `isarchived` TINYINT(1) NOT NULL DEFAULT 0,
                PRIMARY KEY (`id_choice`)
            ) ENGINE=InnoDB {$charset_collate}",
            "CREATE TABLE IF NOT EXISTS `student_to_campaign` (
                `id_student_to_campaign` VARCHAR(50) NOT NULL,
                `id_student` VARCHAR(50) NOT NULL,
                `id_campaign` VARCHAR(50) NOT NULL,
                `num_candidate` INT NULL,
                `status_candidate` VARCHAR(50) NULL,
                `date_add` DATETIME NULL,
                PRIMARY KEY (`id_student_to_campaign`),
                UNIQUE KEY `uniq_student_campaign` (`id_student`, `id_campaign`)
            ) ENGINE=InnoDB {$charset_collate}",
            "CREATE TABLE IF NOT EXISTS `student_choice` (
                `id_student_choice` VARCHAR(50) NOT NULL,
                `id_student_to_campaign` VARCHAR(50) NOT NULL,
                `id_choice` VARCHAR(50) NOT NULL,
                `choice_order` INT NOT NULL,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                PRIMARY KEY (`id_student_choice`),
                UNIQUE KEY `uniq_student_choice_order` (`id_student_to_campaign`, `choice_order`),
                UNIQUE KEY `uniq_student_choice_value` (`id_student_to_campaign`, `id_choice`)
            ) ENGINE=InnoDB {$charset_collate}",
            "CREATE TABLE IF NOT EXISTS `Asso_4` (
                `id_campaign` VARCHAR(50) NOT NULL,
                `id_choice` VARCHAR(50) NOT NULL,
                PRIMARY KEY (`id_campaign`, `id_choice`)
            ) ENGINE=InnoDB {$charset_collate}",
        );

        foreach ($sql as $query) {
            dbDelta($query);
        }
    }
}