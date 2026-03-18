<?php

class ParcoursupPlugin_Admin_Responses
{
    public static function display()
    {
        $campaigns = ParcoursupPlugin_Crud_Campaign::getAll();
        $id_campaign = isset($_GET['filter_campaign']) ? sanitize_text_field($_GET['filter_campaign']) : '';
        $rows = ParcoursupPlugin_Crud_Student_Choice::getGroupedByCampaign($id_campaign);

        print '<div class="wrap parcoursupplugin-admin">';
        print '<h1>Reponses et export CSV</h1>';
        print '<div class="parcoursupplugin-block">';
        print '<form method="get" action="' . esc_url(admin_url('admin.php')) . '" class="parcoursupplugin-filter-form">';
        print '<input type="hidden" name="page" value="parcoursupplugin_responses" />';
        print '<label>Filtrer par campagne</label>';
        print '<select name="filter_campaign">';
        print '<option value="">Toutes les campagnes</option>';
        foreach ($campaigns as $campaign) {
            print '<option value="' . esc_attr($campaign['id_campaign']) . '" ' . selected($id_campaign, $campaign['id_campaign'], false) . '>' . esc_html($campaign['name_campaign']) . '</option>';
        }
        print '</select>';
        print '<button type="submit" class="button button-secondary">Filtrer</button>';
        if ($id_campaign !== '') {
            $export_url = wp_nonce_url(add_query_arg(array('action' => 'parcoursupplugin_export_campaign_csv', 'id_campaign' => $id_campaign), admin_url('admin-post.php')), 'parcoursupplugin_export_campaign_csv');
            print ' <a class="button button-primary" href="' . esc_url($export_url) . '">Exporter en CSV</a>';
        }
        print '</form>';
        print '</div>';

        print '<div class="parcoursupplugin-block">';
        print '<table class="widefat striped"><thead><tr><th>Etudiant</th><th>Email</th><th>Campagne</th><th>Numero</th><th>Statut</th><th>Choix 1</th><th>Choix 2</th><th>Choix 3</th><th>Date</th></tr></thead><tbody>';
        if (empty($rows)) {
            print '<tr><td colspan="9">Aucune reponse.</td></tr>';
        } else {
            foreach ($rows as $row) {
                print '<tr>';
                print '<td>' . esc_html($row['student']) . '</td>';
                print '<td>' . esc_html($row['email']) . '</td>';
                print '<td>' . esc_html($row['campaign']) . '</td>';
                print '<td>' . esc_html((string) $row['num_candidate']) . '</td>';
                print '<td>' . esc_html((string) $row['status_candidate']) . '</td>';
                print '<td>' . esc_html($row['choice_1']) . '</td>';
                print '<td>' . esc_html($row['choice_2']) . '</td>';
                print '<td>' . esc_html($row['choice_3']) . '</td>';
                print '<td>' . esc_html((string) $row['date_add']) . '</td>';
                print '</tr>';
            }
        }
        print '</tbody></table>';
        print '</div>';
        print '</div>';
    }
}