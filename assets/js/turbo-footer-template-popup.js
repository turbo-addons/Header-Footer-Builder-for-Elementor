jQuery(document).ready(function ($) {

    $('#trad_footer_display_targets').select2({
        placeholder: "Select Display Targets",
        width: '100%',
        closeOnSelect: false
    });

    $('#trad_footer_edit_display_targets').select2({
        placeholder: "Select Display Targets",
        width: '100%',
        closeOnSelect: false
    });
    
    // Apply Select2 styling to both selects
    $('#trad_footer_include_pages, #trad_footer_exclude_pages').select2({
        width: '100%',
        placeholder: 'Select pages',
        allowClear: true
    });
    
    // 1. Intercept "Add New" button
    const addNewBtn = $('a.page-title-action');
    if (addNewBtn.length && window.location.href.includes('post_type=trad_footer_template')) {
        addNewBtn.on('click', function (e) {
            e.preventDefault();
            $('#trad-footer-template-popup').fadeIn();
        });
    }

    // 2. Cancel popup
    $('#trad-cancel-footer-template').on('click', function () {
        $('#trad-footer-template-popup').fadeOut();
    });

    // 3. Create template via AJAX
    $('#trad-create-footer-template').on('click', function () {
        const title = $('#trad-footer-template-title').val().trim();
        const includePages = $('#trad_footer_include_pages').val() || [];
        const excludePages = $('#trad_footer_exclude_pages').val() || [];
        const displayTargets = $('#trad_footer_display_targets').val() || [];

        if (!title) {
            alert('Please enter a template name.');
            return;
        }

        $.post(ajaxurl, {
            action: 'trad_create_footer_template',
            title: title,
            include_pages: includePages,
            exclude_pages: excludePages,
            display_targets: displayTargets,
            _ajax_nonce: trad_footer_condition_nonce.nonce
        }, function (response) {
            if (response.success && response.data.edit_url) {
                window.location.href = response.data.edit_url;
            } else {
                alert(response.data.message || 'Something went wrong.');
            }
        });
    });

    // Select All Include Footer
    $(document).on('change', '#select_all_include_footer', function () {
        if ($(this).is(':checked')) {
            $('#trad_footer_include_pages > option').prop('selected', true);
        } else {
            $('#trad_footer_include_pages > option').prop('selected', false);
        }
        $('#trad_footer_include_pages').trigger('change');
    });

    // Select All Exclude Footer
    $(document).on('change', '#select_all_exclude_footer', function () {
        if ($(this).is(':checked')) {
            $('#trad_footer_exclude_pages > option').prop('selected', true);
        } else {
            $('#trad_footer_exclude_pages > option').prop('selected', false);
        }
        $('#trad_footer_exclude_pages').trigger('change');
    });

    // Edit Conditions Button Click
    $(document).on('click', '.trad-footer-edit-conditions-button', function () {
        const postId = $(this).data('post-id');
        $('#trad_footer_conditions_post_id').val(postId);
        
        // Load existing conditions
        $.post(ajaxurl, {
            action: 'trad_get_footer_conditions_popup',
            post_id: postId,
            _ajax_nonce: trad_footer_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                const data = response.data;
                
                // Set include pages
                $('#trad_footer_edit_include_pages').val(data.include).trigger('change');
                
                // Set exclude pages
                $('#trad_footer_edit_exclude_pages').val(data.exclude).trigger('change');
                
                // Set display targets
                $('#trad_footer_edit_display_targets').val(data.targets).trigger('change');
                
                // Show modal
                $('#trad-footer-conditions-modal').fadeIn();
            }
        });
    });

    // Cancel Edit Conditions
    $('#trad-cancel-footer-condition-edit').on('click', function () {
        $('#trad-footer-conditions-modal').fadeOut();
    });

    // Save Edit Conditions
    $('#trad-save-footer-condition-edit').on('click', function () {
        const postId = $('#trad_footer_conditions_post_id').val();
        const includePages = $('#trad_footer_edit_include_pages').val() || [];
        const excludePages = $('#trad_footer_edit_exclude_pages').val() || [];
        const displayTargets = $('#trad_footer_edit_display_targets').val() || [];

        $.post(ajaxurl, {
            action: 'trad_save_footer_conditions',
            post_id: postId,
            include_pages: includePages,
            exclude_pages: excludePages,
            display_targets: displayTargets,
            _ajax_nonce: trad_footer_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                $('#trad-footer-conditions-modal').fadeOut();
                location.reload(); // Refresh to show updated data
            } else {
                alert('Error saving conditions');
            }
        });
    });

    // Apply Select2 to edit modal selects
    $('#trad_footer_edit_include_pages, #trad_footer_edit_exclude_pages').select2({
        width: '100%',
        placeholder: 'Select pages',
        allowClear: true
    });

});
