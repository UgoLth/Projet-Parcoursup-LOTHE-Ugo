<?php

class ParcoursupPlugin_Admin_Choices
{
    public static function display()
    {
        $choices = ParcoursupPlugin_Crud_Choice::getAll();
        $campaigns = ParcoursupPlugin_Crud_Campaign::getAll();
        $edit = isset($_GET['edit_choice']) ? ParcoursupPlugin_Crud_Choice::getById(sanitize_text_field($_GET['edit_choice'])) : array();
        $linked_campaign_ids = !empty($edit) ? ParcoursupPlugin_Crud_Campaign_Choice::getCampaignIdsByChoice($edit['id_choice']) : array();

        print '<div class="wrap parcoursupplugin-admin">';
        print '<h1>Choix / Formations</h1>';
        print self::notice();
        print '<div class="parcoursupplugin-grid">';

        print '<div class="parcoursupplugin-block">';
        print '<h2>' . (!empty($edit) ? 'Modifier un choix' : 'Ajouter un choix') . '</h2>';
        print '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="parcoursupplugin-admin-form">';
        wp_nonce_field('parcoursupplugin_save_choice');
        print '<input type="hidden" name="action" value="parcoursupplugin_save_choice" />';
        print '<input type="hidden" name="id_choice" value="' . esc_attr(isset($edit['id_choice']) ? $edit['id_choice'] : '') . '" />';
        print '<label>Nom</label><input type="text" name="name_choice" value="' . esc_attr(isset($edit['name_choice']) ? $edit['name_choice'] : '') . '" required />';
        print '<label>Description</label><textarea name="desc_choice" rows="4">' . esc_textarea(isset($edit['desc_choice']) ? $edit['desc_choice'] : '') . '</textarea>';
        print '<label>Campagnes</label><select name="campaign_ids[]" multiple size="6">';
        foreach ($campaigns as $campaign) {
            print '<option value="' . esc_attr($campaign['id_campaign']) . '" ' . selected(in_array($campaign['id_campaign'], $linked_campaign_ids, true), true, false) . '>' . esc_html($campaign['name_campaign']) . '</option>';
        }
        print '</select>';
        print '<label class="parcoursupplugin-checkbox"><input type="checkbox" name="isactivated" value="1" ' . checked(!empty($edit['isactivated']) || empty($edit), true, false) . ' /> Actif</label>';
        print '<label class="parcoursupplugin-checkbox"><input type="checkbox" name="isarchived" value="1" ' . checked(!empty($edit['isarchived']), true, false) . ' /> Archive</label>';
        print '<button type="submit" class="button button-primary">Enregistrer</button>';
        print '</form>';
        print '</div>';

        print '<div class="parcoursupplugin-block">';
        print '<h2>Liste</h2>';
        print '<table class="widefat striped"><thead><tr><th>Nom</th><th>Campagnes</th><th>Etat</th><th>Actions</th></tr></thead><tbody>';
        if (empty($choices)) {
            print '<tr><td colspan="4">Aucun choix.</td></tr>';
        } else {
            foreach ($choices as $choice) {
                $edit_url = add_query_arg(array('page' => 'parcoursupplugin_choices', 'edit_choice' => $choice['id_choice']), admin_url('admin.php'));
                $delete_url = wp_nonce_url(add_query_arg(array('action' => 'parcoursupplugin_delete_choice', 'id_choice' => $choice['id_choice']), admin_url('admin-post.php')), 'parcoursupplugin_delete_choice');
                $names = array();
                foreach (ParcoursupPlugin_Crud_Campaign_Choice::getCampaignIdsByChoice($choice['id_choice']) as $id_campaign) {
                    $campaign = ParcoursupPlugin_Crud_Campaign::getById($id_campaign);
                    if (!empty($campaign) && isset($campaign['name_campaign'])) {
                        $names[] = $campaign['name_campaign'];
                    }
                }
                print '<tr>';
                print '<td>' . esc_html($choice['name_choice']) . '</td>';
                print '<td>' . esc_html(implode(', ', $names)) . '</td>';
                print '<td>' . (!empty($choice['isactivated']) ? 'Actif' : 'Inactif') . ' / ' . (!empty($choice['isarchived']) ? 'Archive' : 'Visible') . '</td>';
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
            return '<div class="notice notice-success"><p>Choix enregistre.</p></div>';
        }
        if ($status === 'deleted') {
            return '<div class="notice notice-success"><p>Choix supprime.</p></div>';
        }

        return '<div class="notice notice-error"><p>Operation impossible. Le choix est peut-etre deja utilise.</p></div>';
    }
}