<?php

add_action('admin_post_nopriv_parcoursupplugin_login', array('ParcoursupPlugin_Actions_Front_Index', 'login'));
add_action('admin_post_parcoursupplugin_login', array('ParcoursupPlugin_Actions_Front_Index', 'login'));
add_action('admin_post_nopriv_parcoursupplugin_register', array('ParcoursupPlugin_Actions_Front_Index', 'register'));
add_action('admin_post_parcoursupplugin_register', array('ParcoursupPlugin_Actions_Front_Index', 'register'));
add_action('admin_post_parcoursupplugin_logout', array('ParcoursupPlugin_Actions_Front_Index', 'logout'));
add_action('admin_post_parcoursupplugin_save_choices', array('ParcoursupPlugin_Actions_Front_Index', 'save_choices'));

class ParcoursupPlugin_Actions_Front_Index
{
    public static function login()
    {
        check_admin_referer('parcoursupplugin_login');

        $email = isset($_POST['email_student']) ? sanitize_email($_POST['email_student']) : '';
        $password = isset($_POST['password_student']) ? (string) $_POST['password_student'] : '';
        $student = ParcoursupPlugin_Crud_Student::getByEmail($email);

        if (empty($student) || empty($student['isactivated']) || !empty($student['isarchived']) || !ParcoursupPlugin_Crud_Student::verifyPassword($student, $password)) {
            self::redirectFront(array('login_error' => 1, 'auth' => 'login'));
        }

        $_SESSION['parcoursupplugin_student_id'] = (string) $student['id_student'];
        self::redirectFront(array('login_success' => 1));
    }

    public static function register()
    {
        check_admin_referer('parcoursupplugin_register');

        $fname_student = isset($_POST['fname_student']) ? sanitize_text_field($_POST['fname_student']) : '';
        $lname_student = isset($_POST['lname_student']) ? sanitize_text_field($_POST['lname_student']) : '';
        $email_student = isset($_POST['email_student']) ? sanitize_email($_POST['email_student']) : '';
        $password = isset($_POST['password_student']) ? (string) $_POST['password_student'] : '';
        $password_confirm = isset($_POST['password_student_confirm']) ? (string) $_POST['password_student_confirm'] : '';

        if ($fname_student === '' || $lname_student === '' || !is_email($email_student) || $password === '' || $password !== $password_confirm) {
            self::redirectFront(array('register_error' => 1, 'auth' => 'register'));
        }

        if (!empty(ParcoursupPlugin_Crud_Student::getByEmail($email_student))) {
            self::redirectFront(array('register_exists' => 1, 'auth' => 'register'));
        }

        $saved = ParcoursupPlugin_Crud_Student::save(array(
            'fname_student' => $fname_student,
            'lname_student' => $lname_student,
            'email_student' => $email_student,
            'password' => $password,
            'isactivated' => 1,
            'isarchived' => 0,
        ));

        if (!$saved) {
            self::redirectFront(array('register_error' => 1, 'auth' => 'register'));
        }

        $student = ParcoursupPlugin_Crud_Student::getByEmail($email_student);
        if (empty($student) || !isset($student['id_student'])) {
            self::redirectFront(array('register_error' => 1, 'auth' => 'register'));
        }

        $campaign = ParcoursupPlugin_Crud_Campaign::getCurrentActive();
        if (!empty($campaign) && isset($campaign['id_campaign'])) {
            ParcoursupPlugin_Crud_Student_To_Campaign::save(array(
                'id_student' => (string) $student['id_student'],
                'id_campaign' => (string) $campaign['id_campaign'],
                'status_candidate' => 'pending',
            ));
        }

        $_SESSION['parcoursupplugin_student_id'] = (string) $student['id_student'];
        self::redirectFront(array('register_success' => 1));
    }

    public static function logout()
    {
        check_admin_referer('parcoursupplugin_logout');

        unset($_SESSION['parcoursupplugin_student_id']);
        self::redirectFront(array('logout_success' => 1, 'auth' => 'login'));
    }

    public static function save_choices()
    {
        if (!self::isLogged()) {
            self::redirectFront(array('login_error' => 1, 'auth' => 'login'));
        }

        check_admin_referer('parcoursupplugin_save_choices');

        $id_student_to_campaign = isset($_POST['id_student_to_campaign']) ? sanitize_text_field($_POST['id_student_to_campaign']) : '';
        $choice_ids = array(
            isset($_POST['choice_1']) ? sanitize_text_field($_POST['choice_1']) : '',
            isset($_POST['choice_2']) ? sanitize_text_field($_POST['choice_2']) : '',
            isset($_POST['choice_3']) ? sanitize_text_field($_POST['choice_3']) : '',
        );

        $assignment = ParcoursupPlugin_Crud_Student_To_Campaign::getById($id_student_to_campaign);
        if (empty($assignment) || !isset($assignment['id_student']) || $assignment['id_student'] !== self::getStudentId()) {
            self::redirectFront(array('save_error' => 1));
        }

        $saved = ParcoursupPlugin_Crud_Student_Choice::saveOrderedChoices($id_student_to_campaign, $choice_ids);
        self::redirectFront(array($saved ? 'parcoursup_confirm' : 'save_error' => 1));
    }

    public static function isLogged()
    {
        return self::getStudentId() !== '';
    }

    public static function getStudentId()
    {
        return isset($_SESSION['parcoursupplugin_student_id']) ? (string) $_SESSION['parcoursupplugin_student_id'] : '';
    }

    public static function getCurrentStudent()
    {
        $id_student = self::getStudentId();
        if ($id_student === '') {
            return array();
        }

        return ParcoursupPlugin_Crud_Student::getById($id_student);
    }

    private static function redirectFront($args = array())
    {
        $referer = wp_get_referer();
        if (!$referer) {
            $referer = home_url('/');
        }

        $url = add_query_arg($args, $referer);
        wp_safe_redirect($url);
        exit;
    }
}
