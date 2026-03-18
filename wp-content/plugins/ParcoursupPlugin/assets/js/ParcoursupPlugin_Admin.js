jQuery(function ($) {
    $(document).on('click', '.parcoursupplugin-delete-action', function () {
        return window.confirm('Confirmer la suppression ?');
    });
});