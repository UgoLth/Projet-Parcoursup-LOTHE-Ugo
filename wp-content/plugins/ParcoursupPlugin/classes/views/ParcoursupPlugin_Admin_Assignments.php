<?php

class ParcoursupPlugin_Admin_Assignments
{
    public static function display()
    {
        $students = ParcoursupPlugin_Crud_Student::getActive();
        $campaigns = ParcoursupPlugin_Crud_Campaign::getAll();
        $rows = ParcoursupPlugin_Crud_Student_To_Campaign::getAllDetailed();
        $edit = isset($_GET['edit_assignment']) ? ParcoursupPlugin_Crud_Student_To_Campaign::getById(sanitize_text_field($_GET['edit_assignment'])) : array();

        print '<div class="wrap parcoursupplugin-admin">';
        print '<h1>Affectations etudiant / campagne</h1>';
        print self::notice();
        print '<div class="parcoursupplugin-grid">';

        print '<div class="parcoursupplugin-block">';
        print '<h2>' . (!empty($edit) ? 'Modifier une affectation' : 'Ajouter une affectation') . '</h2>';
        print '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="parcoursupplugin-admin-form">';
        wp_nonce_field('parcoursupplugin_save_assignment');
        print '<input type="hidden" name="action" value="parcoursupplugin_save_assignment" />';
        print '<input type="hidden" name="id_student_to_campaign" value="' . esc_attr(isset($edit['id_student_to_campaign']) ? $edit['id_student_to_campaign'] : '') . '" />';
        print '<label>Etudiant</label><select name="id_student" required>';
        print '<option value="">Choisir...</option>';
        foreach ($students as $student) {
            $label = trim($student['fname_student'] . ' ' . $student['lname_student']) . ' - ' . $student['email_student'];
            print '<option value="' . esc_attr($student['id_student']) . '" ' . selected(isset($edit['id_student']) ? $edit['id_student'] : '', $student['id_student'], false) . '>' . esc_html($label) . '</option>';
        }
        print '</select>';
        print '<label>Campagne</label><select name="id_campaign" required>';
        print '<option value="">Choisir...</option>';
        foreach ($campaigns as $campaign) {
            print '<option value="' . esc_attr($campaign['id_campaign']) . '" ' . selected(isset($edit['id_campaign']) ? $edit['id_campaign'] : '', $campaign['id_campaign'], false) . '>' . esc_html($campaign['name_campaign']) . '</option>';
        }
        print '</select>';
        print '<label>Numero candidat</label><input type="number" name="num_candidate" value="' . esc_attr(isset($edit['num_candidate']) ? $edit['num_candidate'] : '') . '" />';
        print '<label>Statut</label><input type="text" name="status_candidate" value="' . esc_attr(isset($edit['status_candidate']) ? $edit['status_candidate'] : 'pending') . '" />';
        print '<button type="submit" class="button button-primary">Enregistrer</button>';
        print '</form>';
        print '</div>';

        print '<div class="parcoursupplugin-block">';
        print '<h2>Liste</h2>';
        print '<table class="widefat striped"><thead><tr><th>Etudiant</th><th>Campagne</th><th>Numero</th><th>Statut</th><th>Actions</th></tr></thead><tbody>';
        if (empty($rows)) {
            print '<tr><td colspan="5">Aucune affectation.</td></tr>';
        } else {
            foreach ($rows as $row) {
                $edit_url = add_query_arg(array('page' => 'parcoursupplugin_assignments', 'edit_assignment' => $row['id_student_to_campaign']), admin_url('admin.php'));
                $delete_url = wp_nonce_url(add_query_arg(array('action' => 'parcoursupplugin_delete_assignment', 'id_student_to_campaign' => $row['id_student_to_campaign']), admin_url('admin-post.php')), 'parcoursupplugin_delete_assignment');
                print '<tr>';
                print '<td>' . esc_html(trim($row['fname_student'] . ' ' . $row['lname_student'])) . '</td>';
                print '<td>' . esc_html($row['name_campaign']) . '</td>';
                print '<td>' . esc_html((string) $row['num_candidate']) . '</td>';
                print '<td>' . esc_html((string) $row['status_candidate']) . '</td>';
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
            return '<div class="notice notice-success"><p>Affectation enregistree.</p></div>';
        }
        if ($status === 'deleted') {
            return '<div class="notice notice-success"><p>Affectation supprimee.</p></div>';
        }

        return '<div class="notice notice-error"><p>Operation impossible. Cette relation existe deja ou des choix sont deja enregistres.</p></div>';
    }
}