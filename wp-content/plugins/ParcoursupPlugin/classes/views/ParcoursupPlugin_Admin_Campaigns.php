<?php

class ParcoursupPlugin_Admin_Campaigns
{
    public static function display()
    {
        $campaigns = ParcoursupPlugin_Crud_Campaign::getAll();
        $edit = isset($_GET['edit_campaign']) ? ParcoursupPlugin_Crud_Campaign::getById(sanitize_text_field($_GET['edit_campaign'])) : array();

        print '<div class="wrap parcoursupplugin-admin">';
        print '<h1>Campagnes</h1>';
        print self::notice();

        print '<div class="parcoursupplugin-grid">';
        print '<div class="parcoursupplugin-block">';
        print '<h2>' . (!empty($edit) ? 'Modifier une campagne' : 'Ajouter une campagne') . '</h2>';
        print '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="parcoursupplugin-admin-form">';
        wp_nonce_field('parcoursupplugin_save_campaign');
        print '<input type="hidden" name="action" value="parcoursupplugin_save_campaign" />';
        print '<input type="hidden" name="id_campaign" value="' . esc_attr(isset($edit['id_campaign']) ? $edit['id_campaign'] : '') . '" />';
        print '<label>Nom</label><input type="text" name="name_campaign" value="' . esc_attr(isset($edit['name_campaign']) ? $edit['name_campaign'] : '') . '" required />';
        print '<label>Description</label><textarea name="desc_campaign" rows="4">' . esc_textarea(isset($edit['desc_campaign']) ? $edit['desc_campaign'] : '') . '</textarea>';
        print '<label>Date debut</label><input type="datetime-local" name="startdate" value="' . esc_attr(self::datetimeLocal(isset($edit['startdate']) ? $edit['startdate'] : '')) . '" />';
        print '<label>Date fin</label><input type="datetime-local" name="end_date" value="' . esc_attr(self::datetimeLocal(isset($edit['end_date']) ? $edit['end_date'] : '')) . '" />';
        print '<label class="parcoursupplugin-checkbox"><input type="checkbox" name="isactivated" value="1" ' . checked(!empty($edit['isactivated']) || empty($edit), true, false) . ' /> Active</label>';
        print '<button type="submit" class="button button-primary">Enregistrer</button>';
        print '</form>';
        print '</div>';

        print '<div class="parcoursupplugin-block">';
        print '<h2>Liste</h2>';
        print '<table class="widefat striped"><thead><tr><th>Nom</th><th>Dates</th><th>Active</th><th>Reponses</th><th>Actions</th></tr></thead><tbody>';
        if (empty($campaigns)) {
            print '<tr><td colspan="5">Aucune campagne.</td></tr>';
        } else {
            foreach ($campaigns as $campaign) {
                $edit_url = add_query_arg(array('page' => 'parcoursupplugin_campaigns', 'edit_campaign' => $campaign['id_campaign']), admin_url('admin.php'));
                $delete_url = wp_nonce_url(add_query_arg(array('action' => 'parcoursupplugin_delete_campaign', 'id_campaign' => $campaign['id_campaign']), admin_url('admin-post.php')), 'parcoursupplugin_delete_campaign');
                print '<tr>';
                print '<td>' . esc_html($campaign['name_campaign']) . '</td>';
                print '<td>' . esc_html((string) $campaign['startdate']) . '<br />' . esc_html((string) $campaign['end_date']) . '</td>';
                print '<td>' . (!empty($campaign['isactivated']) ? 'Oui' : 'Non') . '</td>';
                print '<td>' . (int) ParcoursupPlugin_Crud_Campaign::countResponses($campaign['id_campaign']) . '</td>';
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
            return '<div class="notice notice-success"><p>Campagne enregistree.</p></div>';
        }
        if ($status === 'deleted') {
            return '<div class="notice notice-success"><p>Campagne supprimee.</p></div>';
        }

        return '<div class="notice notice-error"><p>Operation impossible. Verifie les contraintes du projet.</p></div>';
    }

    private static function datetimeLocal($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        return preg_replace('/\s/', 'T', substr($value, 0, 16));
    }
}