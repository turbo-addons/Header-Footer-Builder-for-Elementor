jQuery(document).ready(function ($) {

    $('#tahefobu_display_targets').select2({
        placeholder: "Select Display Targets",
        width: '100%',
        closeOnSelect: false
    });

    $('#tahefobu_edit_display_targets').select2({
        placeholder: "Select Display Targets",
        width: '100%',
        closeOnSelect: false
    });
    
// Apply Select2 styling to both selects
    $('#tahefobu_include_pages, #tahefobu_exclude_pages').select2({
        width: '100%',
        placeholder: 'Select pages',
        allowClear: true,
        closeOnSelect: false,
        dropdownParent: $('#tahefobu-header-template-popup')
    });
    
    // 1. Intercept "Add New" button
    const addNewBtn = $('a.page-title-action');
    if (addNewBtn.length && window.location.href.includes('post_type=tahefobu_header')) {
        addNewBtn.on('click', function (e) {
            e.preventDefault();
            $('#tahefobu-header-template-popup').fadeIn();
        });
    }

    // 2. Cancel popup
    $('#tahefobu-cancel-template').on('click', function () {
        $('#tahefobu-header-template-popup').fadeOut();
    });

    // 3. Create template via AJAX
    $('#tahefobu-create-template').on('click', function () {
    const title = $('#tahefobu-header-template-title').val().trim();
    const includePages = $('#tahefobu_include_pages').val() || [];
    const excludePages = $('#tahefobu_exclude_pages').val() || [];
    const isSticky = $('#tahefobu_is_sticky').is(':checked') ? 1 : 0;
    const hasAnimation = $('#tahefobu_has_animation').is(':checked') ? 1 : 0;
    const displayTargets = $('#tahefobu_display_targets').val() || [];

    if (!title) {
        alert('Please enter a template name.');
        return;
    }

    $.post(ajaxurl, {
        action: 'tahefobu_create_header_template',
        title: title,
        include_pages: includePages,
        exclude_pages: excludePages,
        is_sticky: isSticky,
        has_animation: hasAnimation,
        display_targets: displayTargets,
        _ajax_nonce: tahefobu_header_condition_nonce.nonce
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
            $('#tahefobu_include_pages > option').prop('selected', true);
        } else {
            $('#tahefobu_include_pages > option').prop('selected', false);
        }
        $('#tahefobu_include_pages').trigger('change');
    });

    // Select All Exclude
    $(document).on('change', '#select_all_exclude', function () {
        if ($(this).is(':checked')) {
            $('#tahefobu_exclude_pages > option').prop('selected', true);
        } else {
            $('#tahefobu_exclude_pages > option').prop('selected', false);
        }
        $('#tahefobu_exclude_pages').trigger('change');
    });

    // Edit Conditions Button Click
    $(document).on('click', '.tahefobu-edit-conditions-button', function () {
        const postId = $(this).data('post-id');
        $('#tahefobu_conditions_post_id').val(postId);
        
        // Show modal immediately for better UX
        $('#tahefobu-conditions-modal').fadeIn();
        
        // Load existing conditions
        $.post(ajaxurl, {
            action: 'tahefobu_get_header_conditions',
            post_id: postId,
            _ajax_nonce: tahefobu_header_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                const data = response.data;
                
                // Populate include pages with existing selections
                if (data.include_pages && data.include_pages.length > 0) {
                    data.include_pages.forEach(function(page) {
                        const option = new Option(page.text, page.id, true, true);
                        $('#tahefobu_edit_include_pages').append(option);
                    });
                }
                $('#tahefobu_edit_include_pages').trigger('change');
                
                // Populate exclude pages with existing selections
                if (data.exclude_pages && data.exclude_pages.length > 0) {
                    data.exclude_pages.forEach(function(page) {
                        const option = new Option(page.text, page.id, true, true);
                        $('#tahefobu_edit_exclude_pages').append(option);
                    });
                }
                $('#tahefobu_edit_exclude_pages').trigger('change');
                
                // Set display targets
                $('#tahefobu_edit_display_targets').val(data.display_targets).trigger('change');
                
                // Set checkboxes
                $('#tahefobu_edit_is_sticky').prop('checked', data.is_sticky == 1);
                $('#tahefobu_edit_has_animation').prop('checked', data.has_animation == 1);
            }
        });
    });

    // Cancel Edit Conditions
    $('#tahefobu-cancel-condition-edit').on('click', function () {
        // Clear select2 fields
        $('#tahefobu_edit_include_pages, #tahefobu_edit_exclude_pages').empty().trigger('change');
        $('#tahefobu-conditions-modal').fadeOut();
    });

    // Save Edit Conditions
    $('#tahefobu-save-condition-edit').on('click', function () {
        const postId = $('#tahefobu_conditions_post_id').val();
        const includePages = $('#tahefobu_edit_include_pages').val() || [];
        const excludePages = $('#tahefobu_edit_exclude_pages').val() || [];
        const isSticky = $('#tahefobu_edit_is_sticky').is(':checked') ? 1 : 0;
        const hasAnimation = $('#tahefobu_edit_has_animation').is(':checked') ? 1 : 0;
        const displayTargets = $('#tahefobu_edit_display_targets').val() || [];

        $.post(ajaxurl, {
            action: 'tahefobu_save_header_conditions',
            post_id: postId,
            include_pages: includePages,
            exclude_pages: excludePages,
            is_sticky: isSticky,
            has_animation: hasAnimation,
            display_targets: displayTargets,
            _ajax_nonce: tahefobu_header_condition_nonce.nonce
        }, function (response) {
            if (response.success) {
                // Clear select2 fields
                $('#tahefobu_edit_include_pages, #tahefobu_edit_exclude_pages').empty().trigger('change');
                $('#tahefobu-conditions-modal').fadeOut();
                location.reload(); // Refresh to show updated data
            } else {
                alert('Error saving conditions');
            }
        });
    });

    // Apply Select2 to edit modal selects with AJAX search for better performance
    $('#tahefobu_edit_include_pages, #tahefobu_edit_exclude_pages').select2({
        width: '100%',
        placeholder: 'Select pages',
        allowClear: true,
        closeOnSelect: false,
        dropdownParent: $('#tahefobu-conditions-modal'),
        ajax: {
            url: ajaxurl,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    action: 'tahefobu_search_pages',
                    search: params.term || '',
                    page: params.page || 1,
                    _ajax_nonce: tahefobu_header_condition_nonce.nonce
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.data.results,
                    pagination: {
                        more: data.data.more
                    }
                };
            },
            cache: true
        },
        minimumInputLength: 0
    });

});
