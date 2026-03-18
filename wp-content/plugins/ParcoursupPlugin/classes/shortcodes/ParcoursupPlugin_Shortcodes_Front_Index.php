<?php

add_shortcode('parcoursup_portail', array('ParcoursupPlugin_Shortcodes_Front_Index', 'display'));

class ParcoursupPlugin_Shortcodes_Front_Index
{
    public static function display()
    {
        if (!class_exists('ParcoursupPlugin_Actions_Front_Index')) {
            return '';
        }

        ob_start();

        print '<section class="parcoursupplugin-portal">';
        print self::renderNotice();

        if (!ParcoursupPlugin_Actions_Front_Index::isLogged()) {
            print self::renderAuth();
        } else {
            print self::renderDashboard();
        }

        print '</section>';

        return ob_get_clean();
    }

    private static function renderNotice()
    {
        if (isset($_GET['login_error'])) {
            return '<div class="parcoursupplugin-notice parcoursupplugin-notice-error">Identifiants invalides.</div>';
        }

        if (isset($_GET['register_error'])) {
            return '<div class="parcoursupplugin-notice parcoursupplugin-notice-error">Inscription impossible. Verifiez les champs du formulaire.</div>';
        }

        if (isset($_GET['register_exists'])) {
            return '<div class="parcoursupplugin-notice parcoursupplugin-notice-error">Un compte existe deja avec cet email.</div>';
        }

        if (isset($_GET['register_success'])) {
            return '<div class="parcoursupplugin-notice parcoursupplugin-notice-success">Compte cree avec succes. Vous etes maintenant connecte.</div>';
        }

        if (isset($_GET['save_error'])) {
            return '<div class="parcoursupplugin-notice parcoursupplugin-notice-error">Impossible d enregistrer vos choix.</div>';
        }

        if (isset($_GET['parcoursup_confirm'])) {
            return '<div class="parcoursupplugin-notice parcoursupplugin-notice-success">Vos choix ont bien ete enregistres.</div>';
        }

        if (isset($_GET['logout_success'])) {
            return '<div class="parcoursupplugin-notice parcoursupplugin-notice-success">Vous etes deconnecte.</div>';
        }

        return '';
    }

    private static function renderAuth()
    {
        $active = (isset($_GET['auth']) && $_GET['auth'] === 'register') ? 'register' : 'login';

        return '
        <div class="parcoursupplugin-card parcoursupplugin-auth-card" data-auth-default="' . esc_attr($active) . '">
            <div class="parcoursupplugin-auth-switch">
                <button type="button" class="parcoursupplugin-auth-tab ' . ($active === 'login' ? 'is-active' : '') . '" data-auth-target="login">Connexion</button>
                <button type="button" class="parcoursupplugin-auth-tab ' . ($active === 'register' ? 'is-active' : '') . '" data-auth-target="register">Inscription</button>
            </div>

            <div class="parcoursupplugin-auth-panel ' . ($active === 'login' ? 'is-active' : '') . '" data-auth-panel="login">
                <h2>Connexion etudiant</h2>
                <p>Connectez-vous pour acceder a votre campagne active.</p>
                <form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="parcoursupplugin-form">
                    ' . wp_nonce_field('parcoursupplugin_login', '_wpnonce', true, false) . '
                    <input type="hidden" name="action" value="parcoursupplugin_login" />
                    <label for="parcoursupplugin-email">Email</label>
                    <input type="email" id="parcoursupplugin-email" name="email_student" required />
                    <label for="parcoursupplugin-password">Mot de passe</label>
                    <input type="password" id="parcoursupplugin-password" name="password_student" required />
                    <button type="submit">Se connecter</button>
                </form>
            </div>

            <div class="parcoursupplugin-auth-panel ' . ($active === 'register' ? 'is-active' : '') . '" data-auth-panel="register">
                <h2>Inscription etudiant</h2>
                <p>Creez votre compte avant de vous connecter au parcours.</p>
                <form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="parcoursupplugin-form parcoursupplugin-register-form">
                    ' . wp_nonce_field('parcoursupplugin_register', '_wpnonce', true, false) . '
                    <input type="hidden" name="action" value="parcoursupplugin_register" />
                    <label for="parcoursupplugin-register-fname">Prenom</label>
                    <input type="text" id="parcoursupplugin-register-fname" name="fname_student" required />
                    <label for="parcoursupplugin-register-lname">Nom</label>
                    <input type="text" id="parcoursupplugin-register-lname" name="lname_student" required />
                    <label for="parcoursupplugin-register-email">Email</label>
                    <input type="email" id="parcoursupplugin-register-email" name="email_student" required />
                    <label for="parcoursupplugin-register-password">Mot de passe</label>
                    <input type="password" id="parcoursupplugin-register-password" name="password_student" required />
                    <label for="parcoursupplugin-register-password-confirm">Confirmation du mot de passe</label>
                    <input type="password" id="parcoursupplugin-register-password-confirm" name="password_student_confirm" required />
                    <button type="submit">Creer mon compte</button>
                </form>
            </div>
        </div>';
    }

    private static function renderDashboard()
    {
        $student = ParcoursupPlugin_Actions_Front_Index::getCurrentStudent();
        if (empty($student)) {
            return self::renderAuth();
        }

        $campaign = ParcoursupPlugin_Crud_Student_To_Campaign::getActiveCampaignForStudent($student['id_student']);
        $header = '
            <div class="parcoursupplugin-card parcoursupplugin-card-head">
                <div>
                    <h2>Bienvenue ' . esc_html(trim($student['fname_student'] . ' ' . $student['lname_student'])) . '</h2>
                    <p>Vous devez valider exactement 3 choix dans l ordre.</p>
                </div>
                <form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">
                    ' . wp_nonce_field('parcoursupplugin_logout', '_wpnonce', true, false) . '
                    <input type="hidden" name="action" value="parcoursupplugin_logout" />
                    <button type="submit" class="parcoursupplugin-secondary">Se deconnecter</button>
                </form>
            </div>';

        if (empty($campaign)) {
            return $header . '<div class="parcoursupplugin-card"><p>Aucune campagne active n est disponible pour votre profil.</p></div>';
        }

        $existing = ParcoursupPlugin_Crud_Student_Choice::getByStudentToCampaign($campaign['id_student_to_campaign']);
        if (!empty($existing)) {
            return $header . self::renderConfirmation($campaign, $existing);
        }

        $choices = ParcoursupPlugin_Crud_Choice::getActiveByCampaign($campaign['id_campaign']);
        if (count($choices) < 3) {
            return $header . '<div class="parcoursupplugin-card"><p>Cette campagne ne contient pas encore 3 choix actifs.</p></div>';
        }

        $options = '<option value="">Choisir...</option>';
        foreach ($choices as $choice) {
            $options .= sprintf(
                '<option value="%s">%s</option>',
                esc_attr($choice['id_choice']),
                esc_html($choice['name_choice'])
            );
        }

        return $header . '
            <div class="parcoursupplugin-card">
                <h3>' . esc_html($campaign['name_campaign']) . '</h3>
                <p>' . esc_html((string) $campaign['desc_campaign']) . '</p>
                <form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="parcoursupplugin-form parcoursupplugin-choice-form">
                    ' . wp_nonce_field('parcoursupplugin_save_choices', '_wpnonce', true, false) . '
                    <input type="hidden" name="action" value="parcoursupplugin_save_choices" />
                    <input type="hidden" name="id_student_to_campaign" value="' . esc_attr($campaign['id_student_to_campaign']) . '" />
                    <label for="parcoursupplugin-choice-1">Choix 1</label>
                    <select id="parcoursupplugin-choice-1" class="parcoursupplugin-choice-select" name="choice_1" required>' . $options . '</select>
                    <label for="parcoursupplugin-choice-2">Choix 2</label>
                    <select id="parcoursupplugin-choice-2" class="parcoursupplugin-choice-select" name="choice_2" required disabled>' . $options . '</select>
                    <label for="parcoursupplugin-choice-3">Choix 3</label>
                    <select id="parcoursupplugin-choice-3" class="parcoursupplugin-choice-select" name="choice_3" required disabled>' . $options . '</select>
                    <button type="submit">Valider mes choix</button>
                </form>
            </div>';
    }

    private static function renderConfirmation($campaign, $existing)
    {
        $items = '';
        foreach ($existing as $row) {
            $items .= '<li>Choix ' . esc_html((string) $row['choice_order']) . ' : ' . esc_html((string) $row['name_choice']) . '</li>';
        }

        return '
        <div class="parcoursupplugin-card">
            <h3>Confirmation</h3>
            <p>Campagne : <strong>' . esc_html($campaign['name_campaign']) . '</strong></p>
            <ul class="parcoursupplugin-confirm-list">' . $items . '</ul>
        </div>';
    }
}