jQuery(document).ready(function ($) {

    $('#trad_display_targets').select2({
        placeholder: "Select Display Targets",
        width: '100%',
        closeOnSelect: false
    });

    $('#trad_edit_display_targets').select2({
        placeholder: "Select Display Targets",
        width: '100%',
        closeOnSelect: false
    });
    
// Apply Select2 styling to both selects
    $('#trad_include_pages, #trad_exclude_pages').select2({
        width: '100%',
        placeholder: 'Select pages',
        allowClear: true
    });
    
    // 1. Intercept "Add New" button
    const addNewBtn = $('a.page-title-action');
    if (addNewBtn.length && window.location.href.includes('post_type=trad_header_template')) {
        addNewBtn.on('click', function (e) {
            e.preventDefault();
            $('#trad-header-template-popup').fadeIn();
        });
    }

    // 2. Cancel popup
    $('#trad-cancel-template').on('click', function () {
        $('#trad-header-template-popup').fadeOut();
    });

    // 3. Create template via AJAX
    $('#trad-create-template').on('click', function () {
    const title = $('#trad-header-template-title').val().trim();
    const includePages = $('#trad_include_pages').val() || [];
    const excludePages = $('#trad_exclude_pages').val() || [];
    const isSticky = $('#trad_is_sticky').is(':checked') ? 1 : 0;
    const hasAnimation = $('#trad_has_animation').is(':checked') ? 1 : 0;
    const displayTargets = $('#trad_display_targets').val() || [];

    if (!title) {
        alert('Please enter a template name.');
        return;
    }

    $.post(ajaxurl, {
        action: 'trad_create_header_template',
        title: title,
        include_pages: includePages,
        exclude_pages: excludePages,
        is_sticky: isSticky,
        has_animation: hasAnimation,
        display_targets: displayTargets,
        _ajax_nonce: trad_header_condition_nonce.nonce
    }, function (response) {
        if (response.success && response.data.edit_link) {
            window.location.href = response.data.edit_link;
        } else {
            alert(response.data.message || 'Something went wrong.');
        }
    });
});



    // Select All Include
    $(document).on('change', '#select_all_include', function () {
        if ($(this).is(':checked')) {
            $('#trad_include_pages > option').prop('selected', true);
        } else {
            $('#trad_include_pages > option').prop('selected', false);
        }
        $('#trad_include_pages').trigger('change');
    });

    // Select All Exclude
    $(document).on('change', '#select_all_exclude', function () {
        if ($(this).is(':checked')) {
            $('#trad_exclude_pages > option').prop('selected', true);
        } else {
            $('#trad_exclude_pages > option').prop('selected', false);
        }
        $('#trad_exclude_pages').trigger('change');
    });

    // Edit Conditions Button Click
    $(document).on('click', '.trad-edit-conditions-button', function () {
        const postId = $(this).data('post-id');
        $('#trad_conditions_post_id').val(postId);
        
        // Load existing conditions
        $.post(ajaxurl, {
            action: 'trad_get_header_conditions',
            post_id: postId,
            _ajax_nonce: trad_header_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                const data = response.data;
                
                // Set include pages
                $('#trad_edit_include_pages').val(data.include).trigger('change');
                
                // Set exclude pages
                $('#trad_edit_exclude_pages').val(data.exclude).trigger('change');
                
                // Set display targets
                $('#trad_edit_display_targets').val(data.display_targets).trigger('change');
                
                // Set checkboxes
                $('#trad_edit_is_sticky').prop('checked', data.is_sticky == 1);
                $('#trad_edit_has_animation').prop('checked', data.has_animation == 1);
                
                // Show modal
                $('#trad-conditions-modal').fadeIn();
            }
        });
    });

    // Cancel Edit Conditions
    $('#trad-cancel-condition-edit').on('click', function () {
        $('#trad-conditions-modal').fadeOut();
    });

    // Save Edit Conditions
    $('#trad-save-condition-edit').on('click', function () {
        const postId = $('#trad_conditions_post_id').val();
        const includePages = $('#trad_edit_include_pages').val() || [];
        const excludePages = $('#trad_edit_exclude_pages').val() || [];
        const isSticky = $('#trad_edit_is_sticky').is(':checked') ? 1 : 0;
        const hasAnimation = $('#trad_edit_has_animation').is(':checked') ? 1 : 0;
        const displayTargets = $('#trad_edit_display_targets').val() || [];

        $.post(ajaxurl, {
            action: 'trad_save_header_conditions',
            post_id: postId,
            include_pages: includePages,
            exclude_pages: excludePages,
            is_sticky: isSticky,
            has_animation: hasAnimation,
            display_targets: displayTargets,
            _ajax_nonce: trad_header_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                $('#trad-conditions-modal').fadeOut();
                location.reload(); // Refresh to show updated data
            } else {
                alert('Error saving conditions');
            }
        });
    });

    // Apply Select2 to edit modal selects
    $('#trad_edit_include_pages, #trad_edit_exclude_pages').select2({
        width: '100%',
        placeholder: 'Select pages',
        allowClear: true
    });

});
