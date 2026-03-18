<?php

class ParcoursupPlugin_Crud_Student
{
    public static function getTableName()
    {
        return 'student';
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

        $sql = 'SELECT * FROM `student` ORDER BY `lname_student` ASC, `fname_student` ASC';
        $rows = $wpdb->get_results($sql, ARRAY_A);

        return is_array($rows) ? $rows : array();
    }

    public static function getActive()
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = "SELECT * FROM `student` WHERE `isactivated` = 1 AND `isarchived` = 0 ORDER BY `lname_student` ASC, `fname_student` ASC";
        $rows = $wpdb->get_results($sql, ARRAY_A);

        return is_array($rows) ? $rows : array();
    }

    public static function getById($id_student)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = $wpdb->prepare('SELECT * FROM `student` WHERE `id_student` = %s LIMIT 1', (string) $id_student);
        $row = $wpdb->get_row($sql, ARRAY_A);

        return is_array($row) ? $row : array();
    }

    public static function getByEmail($email)
    {
        global $wpdb;

        if (!self::tableExists()) {
            return array();
        }

        $sql = $wpdb->prepare('SELECT * FROM `student` WHERE `email_student` = %s LIMIT 1', (string) $email);
        $row = $wpdb->get_row($sql, ARRAY_A);

        return is_array($row) ? $row : array();
    }

    public static function save($data = null)
    {
        global $wpdb;

        if (!self::tableExists() || !is_array($data)) {
            return false;
        }

        $id_student = isset($data['id_student']) ? trim((string) $data['id_student']) : '';
        $lname_student = isset($data['lname_student']) ? sanitize_text_field($data['lname_student']) : '';
        $fname_student = isset($data['fname_student']) ? sanitize_text_field($data['fname_student']) : '';
        $email_student = isset($data['email_student']) ? sanitize_email($data['email_student']) : '';
        $password_raw = isset($data['password']) ? (string) $data['password'] : '';
        $isactivated = !empty($data['isactivated']) ? 1 : 0;
        $isarchived = !empty($data['isarchived']) ? 1 : 0;

        if ($lname_student === '' || $fname_student === '' || !is_email($email_student)) {
            return false;
        }

        $existing_by_email = self::getByEmail($email_student);
        if (!empty($existing_by_email) && (!isset($existing_by_email['id_student']) || $existing_by_email['id_student'] !== $id_student)) {
            return false;
        }

        $now = current_time('mysql');

        if ($id_student !== '' && !empty(self::getById($id_student))) {
            $row = array(
                'lname_student' => $lname_student,
                'fname_student' => $fname_student,
                'email_student' => $email_student,
                'updated_at' => $now,
                'isactivated' => $isactivated,
                'isarchived' => $isarchived,
            );
            $formats = array('%s', '%s', '%s', '%s', '%d', '%d');

            if ($password_raw !== '') {
                $row['password'] = password_hash($password_raw, PASSWORD_DEFAULT);
                $formats[] = '%s';
            }

            $updated = $wpdb->update('student', $row, array('id_student' => $id_student), $formats, array('%s'));

            return $updated !== false;
        }

        if ($password_raw === '') {
            return false;
        }

        $id_student = self::generateId();
        $inserted = $wpdb->insert(
            'student',
            array(
                'id_student' => $id_student,
                'lname_student' => $lname_student,
                'fname_student' => $fname_student,
                'email_student' => $email_student,
                'password' => password_hash($password_raw, PASSWORD_DEFAULT),
                'created_at' => $now,
                'updated_at' => $now,
                'isactivated' => $isactivated,
                'isarchived' => $isarchived,
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d')
        );

        return $inserted !== false;
    }

    public static function delete($id_student)
    {
        global $wpdb;

        if (!self::tableExists() || $id_student === '') {
            return false;
        }

        if (class_exists('ParcoursupPlugin_Crud_Student_To_Campaign') && ParcoursupPlugin_Crud_Student_To_Campaign::countByStudent($id_student) > 0) {
            return false;
        }

        $deleted = $wpdb->delete('student', array('id_student' => (string) $id_student), array('%s'));

        return $deleted !== false;
    }

    public static function verifyPassword($student, $password)
    {
        $hash = isset($student['password']) ? (string) $student['password'] : '';
        if ($hash === '') {
            return false;
        }

        if (password_verify($password, $hash)) {
            return true;
        }

        return hash_equals($hash, (string) $password);
    }

    private static function generateId()
    {
        return 'STU-' . gmdate('YmdHis') . '-' . wp_rand(1000, 9999);
    }
}