jQuery(document).ready(function ($) {
    // ✅ INIT Select2 for Create Modal
    $('#trad_display_targets').select2({
       placeholder: "Select Display Targets",
       width: '100%',
       closeOnSelect: false
   });

   // ✅ INIT Select2 for Edit Modal
   $('#trad_edit_display_targets').select2({
       placeholder: "Select Display Targets",
       width: '100%',
       closeOnSelect: false
   });
   // AJAX success block
   $('.trad-edit-conditions-button').on('click', function () {
       const postId = $(this).data('post-id');
       $('#trad_conditions_post_id').val(postId); // set hidden input value

       // 🔄 AJAX to fetch saved conditions
       $.post(ajaxurl, {
           action: 'trad_get_header_conditions',
           post_id: postId
       }, function (response) {
           if (response.success) {
               $('#trad_edit_include_pages').val(response.data.include).trigger('change');
               $('#trad_edit_exclude_pages').val(response.data.exclude).trigger('change');

               $('#trad_edit_is_sticky').prop('checked', response.data.is_sticky == 1);
               $('#trad_edit_has_animation').prop('checked', response.data.has_animation == 1);
               $('#trad_edit_display_targets').val(response.data.display_targets).trigger('change');

               $('#trad-conditions-modal').fadeIn();
               // ✅ Init Select2
               $('#trad_edit_include_pages, #trad_edit_exclude_pages').select2({
                   width: '100%',
                   placeholder: 'Select pages',
                   allowClear: true
               });
           } else {
               alert('Failed to load conditions.');
           }
       });
   });


   $('#trad-cancel-condition-edit').on('click', function () {
       $('#trad-conditions-modal').fadeOut();
   });

   $('#trad-save-condition-edit').on('click', function () {
   const postId = $('#trad_conditions_post_id').val();
   const include = $('#trad_edit_include_pages').val();
   const exclude = $('#trad_edit_exclude_pages').val();
   const isSticky = $('#trad_edit_is_sticky').is(':checked') ? 1 : 0;
   const hasAnimation = $('#trad_edit_has_animation').is(':checked') ? 1 : 0;
   const displayTargets = $('#trad_edit_display_targets').val();

   $.post(ajaxurl, {
       action: 'trad_save_header_conditions',
       post_id: postId,
       include_pages: include,
       exclude_pages: exclude,
       is_sticky: isSticky,
       has_animation: hasAnimation,
       display_targets: displayTargets,
       _ajax_nonce: trad_conditions_nonce_obj.trad_conditions_nonce, // ✅ CORRECT field name
   }, function (res) {
       if (res.success) {
           const $saveBtn = $('#trad-save-condition-edit');

           // ✅ Change button text and style
           $saveBtn.text('✓ Saved').removeClass('trad_condition-save-button-removed').addClass('trad_condition-save-button-success');

           // ✅ Create close button dynamically if not already there
           if (!$('#trad-conditions-close-button').length) {
               $('<button id="trad-conditions-close-button" class="button trad-header-cancel-button" style="margin-left: 10px;">×</button>')
                   .insertAfter($saveBtn)
                   .on('click', function () {
                       $('#trad-conditions-modal').fadeOut();
                       $saveBtn.text('Save').removeClass('trad_condition-save-button-success').addClass('trad_condition-save-button-removed');
                       $(this).remove();
                   });
           }
       } else {
           alert('Failed to save.');
       }
   });
});
});

wp.data.select('core').getEntityRecord('postType', 'trad_header_template', 3071)
