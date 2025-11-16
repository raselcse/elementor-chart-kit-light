jQuery(document).ready(function($) {
    $('.tabs a').on('click', function(e) {
        e.preventDefault();
        var target = $(this).attr('href');
        $('.tab-content').hide();
        $(target).show();
    });
    $('.tabs a:first').trigger('click'); // Show first tab by default
});


jQuery(document).ready(function($) {
    // Handle module toggle
    $('.eck-toggle-module').on('change', function() {
        const moduleKey = $(this).data('module');
        const state = $(this).is(':checked');
        const nonce = $('input[name="nonce"]').val();

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: {
                action: 'eck_toggle_module',
                module: moduleKey,
                state: state,
                nonce: nonce
            },
            success: function(response) {
                if (response.success) {
                    alert(response.data.message);
                } else {
                    alert(response.data.message);
                }
            }
        });
    });

    // Handle saving settings
    $('#eck-settings-form').on('submit', function(e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: {
                action: 'eck_save_settings',
                nonce: $('input[name="nonce"]').val(),
                license_key: $('input[name="license_key"]').val(),
                other_settings: formData
            },
            success: function(response) {
                if (response.success) {
                    alert(response.data.message);
                } else {
                    alert(response.data.message);
                }
            }
        });
    });
});