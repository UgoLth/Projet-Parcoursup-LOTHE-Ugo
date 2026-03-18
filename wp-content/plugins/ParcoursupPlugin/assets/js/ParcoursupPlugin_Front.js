jQuery(function ($) {
    var $authCard = $('.parcoursupplugin-auth-card');
    var $choiceForm = $('.parcoursupplugin-choice-form');

    if ($authCard.length) {
        var $tabs = $authCard.find('.parcoursupplugin-auth-tab');
        var $panels = $authCard.find('.parcoursupplugin-auth-panel');

        function activateAuth(target) {
            $tabs.removeClass('is-active');
            $panels.removeClass('is-active');
            $tabs.filter('[data-auth-target="' + target + '"]').addClass('is-active');
            $panels.filter('[data-auth-panel="' + target + '"]').addClass('is-active');
        }

        $tabs.on('click', function () {
            activateAuth($(this).attr('data-auth-target'));
        });

        activateAuth($authCard.attr('data-auth-default') || 'login');

        $authCard.find('.parcoursupplugin-register-form').on('submit', function () {
            var password = $('#parcoursupplugin-register-password').val();
            var confirmPassword = $('#parcoursupplugin-register-password-confirm').val();

            if (password !== confirmPassword) {
                window.alert(parcoursupplugin_front.password_mismatch);
                return false;
            }

            return true;
        });
    }

    if (!$choiceForm.length) {
        return;
    }

    var $selects = $choiceForm.find('.parcoursupplugin-choice-select');

    function refreshSelectState() {
        var selectedValues = [];

        $selects.each(function () {
            var value = $(this).val();
            if (value) {
                selectedValues.push(value);
            }
        });

        $selects.each(function (index) {
            var $select = $(this);
            var previousValue = index === 0 ? 'ready' : $selects.eq(index - 1).val();
            var currentValue = $select.val();

            $select.prop('disabled', !previousValue);

            $select.find('option').each(function () {
                var optionValue = $(this).attr('value');
                if (!optionValue) {
                    $(this).prop('disabled', false);
                    return;
                }

                var usedElsewhere = selectedValues.indexOf(optionValue) !== -1 && optionValue !== currentValue;
                $(this).prop('disabled', usedElsewhere);
            });
        });
    }

    $selects.on('change', refreshSelectState);
    refreshSelectState();

    $choiceForm.on('submit', function () {
        var values = [];

        $selects.each(function () {
            values.push($(this).val());
        });

        var filtered = values.filter(function (value) {
            return value !== '';
        });

        if (filtered.length !== 3 || new Set(filtered).size !== 3) {
            window.alert(parcoursupplugin_front.need_all_choices);
            return false;
        }

        return true;
    });
});