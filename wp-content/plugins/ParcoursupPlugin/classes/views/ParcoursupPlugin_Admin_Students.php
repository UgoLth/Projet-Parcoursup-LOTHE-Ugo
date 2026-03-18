<?php

class ParcoursupPlugin_Admin_Students
{
    public static function display()
    {
        $students = ParcoursupPlugin_Crud_Student::getAll();
        $edit = isset($_GET['edit_student']) ? ParcoursupPlugin_Crud_Student::getById(sanitize_text_field($_GET['edit_student'])) : array();

        print '<div class="wrap parcoursupplugin-admin">';
        print '<h1>Etudiants</h1>';
        print self::notice();
        print '<div class="parcoursupplugin-grid">';

        print '<div class="parcoursupplugin-block">';
        print '<h2>' . (!empty($edit) ? 'Modifier un etudiant' : 'Ajouter un etudiant') . '</h2>';
        print '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="parcoursupplugin-admin-form">';
        wp_nonce_field('parcoursupplugin_save_student');
        print '<input type="hidden" name="action" value="parcoursupplugin_save_student" />';
        print '<input type="hidden" name="id_student" value="' . esc_attr(isset($edit['id_student']) ? $edit['id_student'] : '') . '" />';
        print '<label>Nom</label><input type="text" name="lname_student" value="' . esc_attr(isset($edit['lname_student']) ? $edit['lname_student'] : '') . '" required />';
        print '<label>Prenom</label><input type="text" name="fname_student" value="' . esc_attr(isset($edit['fname_student']) ? $edit['fname_student'] : '') . '" required />';
        print '<label>Email</label><input type="email" name="email_student" value="' . esc_attr(isset($edit['email_student']) ? $edit['email_student'] : '') . '" required />';
        print '<label>Mot de passe ' . (!empty($edit) ? '(laisser vide pour conserver)' : '') . '</label><input type="password" name="password" value="" ' . (empty($edit) ? 'required' : '') . ' />';
        print '<label class="parcoursupplugin-checkbox"><input type="checkbox" name="isactivated" value="1" ' . checked(!empty($edit['isactivated']) || empty($edit), true, false) . ' /> Actif</label>';
        print '<label class="parcoursupplugin-checkbox"><input type="checkbox" name="isarchived" value="1" ' . checked(!empty($edit['isarchived']), true, false) . ' /> Archive</label>';
        print '<button type="submit" class="button button-primary">Enregistrer</button>';
        print '</form>';
        print '</div>';

        print '<div class="parcoursupplugin-block">';
        print '<h2>Liste</h2>';
        print '<table class="widefat striped"><thead><tr><th>Nom</th><th>Email</th><th>Etat</th><th>Actions</th></tr></thead><tbody>';
        if (empty($students)) {
            print '<tr><td colspan="4">Aucun etudiant.</td></tr>';
        } else {
            foreach ($students as $student) {
                $edit_url = add_query_arg(array('page' => 'parcoursupplugin_students', 'edit_student' => $student['id_student']), admin_url('admin.php'));
                $delete_url = wp_nonce_url(add_query_arg(array('action' => 'parcoursupplugin_delete_student', 'id_student' => $student['id_student']), admin_url('admin-post.php')), 'parcoursupplugin_delete_student');
                print '<tr>';
                print '<td>' . esc_html(trim($student['fname_student'] . ' ' . $student['lname_student'])) . '</td>';
                print '<td>' . esc_html($student['email_student']) . '</td>';
                print '<td>' . (!empty($student['isactivated']) ? 'Actif' : 'Inactif') . ' / ' . (!empty($student['isarchived']) ? 'Archive' : 'Visible') . '</td>';
                print '<td><a class="button button-secondary" href="' . esc_url($edit_url) . '">Modifier</a> <a class="button button-link-delete parcoursupplugin-delete-action" href="' . esc_url($delete_url) . '">Supprimer</a></td>';
                print '</tr>';
            }
        }
        print '</tbody></table>';
        print '</div>';
        print '</div>';
        print '</div>';
    }

    private static function notice()
    {
        if (!isset($_GET['pps_status'])) {
            return '';
        }

        $status = sanitize_text_field($_GET['pps_status']);
        if ($status === 'saved') {
            return '<div class="notice notice-success"><p>Etudiant enregistre.</p></div>';
        }
        if ($status === 'deleted') {
            return '<div class="notice notice-success"><p>Etudiant supprime.</p></div>';
        }

        return '<div class="notice notice-error"><p>Operation impossible. L email existe deja ou cet etudiant est encore affecte.</p></div>';
    }
}