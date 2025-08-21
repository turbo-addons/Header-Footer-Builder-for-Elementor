<?php
if (!defined('ABSPATH')) exit;

/**
 * 1. Register "Header Template" Custom Post Type
 */
add_action('init', function () {
    register_post_type('trad_header_template', [
        'labels' => [
            'name' => __('Header Templates', 'header-footer-builder-for-elementor'),
            'singular_name' => __('Header Template', 'header-footer-builder-for-elementor'),
            'menu_name' => __('Header Template', 'header-footer-builder-for-elementor'),
            'add_new' => __('Add Header Template', 'header-footer-builder-for-elementor'),
            'add_new_item' => __('Add New Header Template', 'header-footer-builder-for-elementor'),
            'edit_item' => __('Edit Header Template', 'header-footer-builder-for-elementor'),
            'new_item' => __('New Header Template', 'header-footer-builder-for-elementor'),
            'view_item' => __('View Header Template', 'header-footer-builder-for-elementor'),
            'all_items' => __('Header Templates', 'header-footer-builder-for-elementor'),
        ],
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => 'ta_templates',
        'supports' => ['title', 'editor', 'elementor'],
        'show_in_rest' => true,
        'exclude_from_search' => true,
        'rewrite' => false,
        'capability_type' => 'post',
    ]);
});

/**
 * 2. Enable Elementor Editor for this CPT
 */
add_action('elementor/init', function () {
    add_post_type_support('trad_header_template', 'elementor');
});

/**
 * 3. -----------------------------Inject the Name Popup Modal in Admin--------------------------
 */
add_action('admin_footer-edit.php', 'trad_render_header_template_popup');
function trad_render_header_template_popup() {
    $screen = get_current_screen();
    if ($screen->post_type !== 'trad_header_template') return;

    $pages = get_pages();
    ?>
    <div id="trad-header-template-popup" class="trad-header-popup-overlay" style="display:none;">
        <div class="trad-header-popup-modal">
            <div class="modal-header-style">
                <h2 class="trad-create-header-popup-headline"><?php esc_html_e('Create New Header', 'header-footer-builder-for-elementor'); ?></h2>
                 <img src="<?php echo esc_url( TA_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/images/turbo-logo.png' ); ?>" alt="<?php esc_attr_e('Turbo Addons Logo', 'header-footer-builder-for-elementor'); ?>">
            </div>

            <!-- Header Title Input -->
            <p class="header-title-modal">Header Name</p>
            <input type="text" id="trad-header-template-title" placeholder="Type header name" />

            <!-- Include Pages Selector -->
           <div class="modal-include-exclude-style">
             <label><?php esc_html_e('Include Pages:', 'header-footer-builder-for-elementor'); ?></label><br>
            <!-- selcect all page// -->
            <label><input type="checkbox" id="select_all_include"> Select All</label><br>
           </div>

            <select class="trad-header-template-title" id="trad_include_pages" multiple>
                <?php foreach ($pages as $page): ?>
                    <option value="<?php echo esc_attr($page->ID); ?>"><?php echo esc_html($page->post_title); ?></option>
                <?php endforeach; ?>
            </select>
            
            <!-- New: Display On -->
            <div class="modal-include-exclude-style">
                <label><?php esc_html_e('Set Display Condition:', 'header-footer-builder-for-elementor'); ?></label>
            </div>

            <select id="trad_display_targets" multiple>
                <option value="entire_site"><?php esc_html_e('Entire Site', 'header-footer-builder-for-elementor'); ?></option>
                <option value="all_posts"><?php esc_html_e('All Blog Posts', 'header-footer-builder-for-elementor'); ?></option>
                <option value="all_archives"><?php esc_html_e('All Archive Pages', 'header-footer-builder-for-elementor'); ?></option>

                <?php if (class_exists('WooCommerce')) : ?>
                    <option value="all_products"><?php esc_html_e('All WooCommerce Products', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_woo"><?php esc_html_e('All WooCommerce Pages', 'header-footer-builder-for-elementor'); ?></option>
                <?php endif; ?>
            </select>



            <!-- Exclude Pages Selector -->
             <div class="modal-include-exclude-style">
                <label><?php esc_html_e('Exclude Pages:', 'header-footer-builder-for-elementor'); ?></label><br>
                <label><input type="checkbox" id="select_all_exclude"> Select All</label><br>
             </div>
           
            <select id="trad_exclude_pages" multiple style="width:100%; min-height:100px;">
                <?php foreach ($pages as $page): ?>
                    <option value="<?php echo esc_attr($page->ID); ?>"><?php echo esc_html($page->post_title); ?></option>
                <?php endforeach; ?>
            </select>
            
            <!------- Header Style Options ------->
            <div class="trad-header-popup-header-style">
                <h3><?php esc_html_e('Header Style', 'header-footer-builder-for-elementor'); ?></h3>
                <div class="trad-style-options">
                    <label>
                        <input type="checkbox" id="trad_is_sticky" /> <?php esc_html_e('Make Header Sticky', 'header-footer-builder-for-elementor'); ?>
                    </label>
                    <label>
                        <input type="checkbox" id="trad_has_animation" /> <?php esc_html_e('Enable Scroll Animation', 'header-footer-builder-for-elementor'); ?>
                    </label>
                </div>  

                <!-- Buttons --submit and cancel -->
                <div class="trad-header-popup-actions" style="margin-top: 15px;">
                    <button class="button trad-header-creat-edit-button" id="trad-create-template"><?php esc_html_e('Create', 'header-footer-builder-for-elementor'); ?></button>
                    <button class="button trad-header-cancel-button" id="trad-cancel-template"><?php esc_html_e('Cancel', 'header-footer-builder-for-elementor'); ?></button>
                </div>
            </div>

        </div>
    </div>
    <script>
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
    </script>
    <?php
    
}

/**
 * 4. Ajax Handler to Create Template
 */
add_action('wp_ajax_trad_create_header_template', function () {
    check_ajax_referer('trad_save_conditions_nonce', '_ajax_nonce');

    if (!current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Permission denied']);
    }

    // $title = sanitize_text_field($_POST['title'] ?? '');
    $title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
    if (empty($title)) {
        wp_send_json_error(['message' => 'Template name is required']);
    }

    $post_id = wp_insert_post([
        'post_title'   => $title,
        'post_type'    => 'trad_header_template',
        'post_status'  => 'publish',
    ]);

    if (is_wp_error($post_id)) {
        wp_send_json_error(['message' => 'Could not create template']);
    }

    update_post_meta( $post_id, '_trad_is_enabled', '1' ); // default Active

    // --------exlude and include page Save include/exclude conditions
    $include_pages = array_map('intval', $_POST['include_pages'] ?? []);
    $exclude_pages = array_map('intval', $_POST['exclude_pages'] ?? []);
    update_post_meta($post_id, '_trad_include_pages', $include_pages);
    update_post_meta($post_id, '_trad_exclude_pages', $exclude_pages);
    // -------End exlude and include page Save include/exclude conditions

 
    //------------- header display style set-------- sticky or fixed//
    $is_sticky = !empty($_POST['is_sticky']) ? 1 : 0;
    $has_animation = !empty($_POST['has_animation']) ? 1 : 0;
    update_post_meta($post_id, '_trad_is_sticky', $is_sticky);
    update_post_meta($post_id, '_trad_has_animation', $has_animation);

      // NEW: Save Display Targets
    //   $display_targets = array_map('sanitize_text_field', $_POST['display_targets'] ?? []);
    $display_targets = [];
    if ( isset( $_POST['display_targets'] ) && is_array( $_POST['display_targets'] ) ) {
        $display_targets = array_map( 'sanitize_text_field', wp_unslash( $_POST['display_targets'] ) );
    }
      update_post_meta($post_id, '_trad_display_targets', $display_targets);


    // Redirect to Elementor editor
    $edit_link = admin_url("post.php?post={$post_id}&action=elementor");
    wp_send_json_success(['edit_link' => $edit_link]);
});


//Add Nonce for Security
add_action('admin_enqueue_scripts', function ($hook) {
    if (
        $hook === 'edit.php' &&
        isset( $_GET['post_type'] ) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $_GET['post_type'] === 'trad_header_template' // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        ) {
        // Enqueue Select2
        wp_enqueue_style('select2', TA_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/vendor/select2/select2.min.css', [], '4.1.0' );
        wp_enqueue_script('select2',TA_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/vendor/select2/select2.min.js', ['jquery'],'4.1.0', true );
        
        // Enqueue custom CSS and JS
        wp_enqueue_style('trad-popup-css', TA_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/css/turbo-header-template-popup.css', [], TA_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION);
        wp_enqueue_script('trad-popup', TA_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/js/turbo-header-template-popup.js', ['jquery', 'select2'], TA_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION, true);
        wp_localize_script('trad-popup', 'trad_header_condition_nonce', [
            'nonce' => wp_create_nonce('trad_save_conditions_nonce')
        ]);
    }
});


/**
 * 5. Add Hidden Admin Page (Optional)
 */
add_action('admin_menu', function () {
    add_submenu_page(null, __('Create Header Template', 'header-footer-builder-for-elementor'), '', 'edit_posts', 'trad_header_template_popup', 'trad_render_header_popup');
});
function trad_render_header_popup() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Create Header Template', 'header-footer-builder-for-elementor'); ?></h1>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="trad_create_header_template">
            <?php wp_nonce_field('trad_create_header_template_nonce'); ?>
            <input type="text" name="trad_header_template_title" placeholder="Enter header name" required>
            <input type="submit" value="Create & Edit with Elementor" class="button button-primary">
        </form>
    </div>
    <?php
}

/**
 * 6. Manual Redirect on POST Create (via form)
 */
add_action('admin_post_trad_create_header_template', function () {
    if (!current_user_can('edit_posts') || !check_admin_referer('trad_create_header_template_nonce')) {
        wp_die( esc_html__( 'Permission denied', 'header-footer-builder-for-elementor' ) );
    }

    $title = isset( $_POST['trad_header_template_title'] ) ? sanitize_text_field( wp_unslash( $_POST['trad_header_template_title'] ) ) : '';
    $post_id = wp_insert_post([
        'post_type' => 'trad_header_template',
        'post_title' => $title,
        'post_status' => 'publish',
    ]);
    update_post_meta( $post_id, '_trad_is_enabled', '1' ); // default Active

    if ($post_id && !is_wp_error($post_id)) {
        wp_redirect(admin_url("post.php?post={$post_id}&action=elementor"));
    } else {
        wp_die( esc_html__( 'Error creating template', 'header-footer-builder-for-elementor' ) );
    }
    exit;
});



function trad_get_matching_header_template_id() {
    if (is_admin() || wp_doing_ajax()) return null;

    $current_page_id = get_queried_object_id();
    $candidates = get_posts([
        'post_type'      => 'trad_header_template',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        // 'suppress_filters' => true,
    ]);

    $woo_pages = function_exists('wc_get_page_id') ? [
        'shop'      => wc_get_page_id('shop'),
        'cart'      => wc_get_page_id('cart'),
        'checkout'  => wc_get_page_id('checkout'),
        'myaccount' => wc_get_page_id('myaccount'),
    ] : [];

    $global_fallback = null;

    foreach ($candidates as $header) {
        $include         = get_post_meta($header->ID, '_trad_include_pages', true) ?: [];
        $exclude         = get_post_meta($header->ID, '_trad_exclude_pages', true) ?: [];
        $display_targets = get_post_meta($header->ID, '_trad_display_targets', true) ?: [];

        // Normalize page IDs as int
        $include = array_map('intval', $include);
        $exclude = array_map('intval', $exclude);

        // Skip if excluded
        if (in_array($current_page_id, $exclude)) continue;

        // Match by Display Target
        if (!empty($display_targets)) {
            if (in_array('entire_site', $display_targets)) return $header->ID;
            if (in_array('all_posts', $display_targets) && is_singular('post')) return $header->ID;
            if (in_array('all_products', $display_targets) && is_singular('product')) return $header->ID;
            if (in_array('all_archives', $display_targets) && is_archive()) return $header->ID;
            if (in_array('all_woo', $display_targets)) {
                if (
                    function_exists('is_woocommerce') && is_woocommerce() ||
                    is_cart() || is_checkout() || is_account_page() ||
                    is_shop() || is_product() || is_product_category() || is_product_tag()
                ) {
                    return $header->ID;
                }
            }
        }

        // Match by include_pages (including Woo special pages)
        if ($current_page_id > 0 && !empty($include)) {
            // Match product single
            if (is_singular('product') && in_array(get_the_ID(), $include)) {
                return $header->ID;
            }

            // Match Shop archive safely if WooCommerce is active
            if ( function_exists('is_shop') && is_shop() && in_array($woo_pages['shop'], $include) ) {
                return $header->ID;
            }

            // Match Woo special pages
            foreach ($woo_pages as $woo_id) {
        if ($woo_id && in_array($woo_id, $include)) {
            if (is_page($woo_id) || is_shop() && $woo_id === wc_get_page_id('shop')) {
                return $header->ID;
            }
        }
    }

            if (in_array($current_page_id, $include)) {
                return $header->ID;
            }

            // Match regular page
            if (in_array($current_page_id, $include)) {
                return $header->ID;
            }
        }

        //  Save fallback if nothing matched
        if (empty($include) && empty($display_targets)) {
            $global_fallback = $header->ID;
        }
    }

    return $global_fallback;
}

add_action('wp_enqueue_scripts', function () {
    if (is_admin()) return;

    $header_template_id = get_option('trad_selected_header_template_id');
    if (
        $header_template_id &&
        class_exists('\Elementor\Plugin') &&
        get_post_type($header_template_id) === 'trad_header_template'
    ) {
        echo '<style>
            header, .site-header, .main-header, .ast-header-break-point, .storefront-header {
                display: none !important;
            }
        </style>';
    }
}, 20);

add_filter('body_class', function ($classes) {
    if (!is_admin() && !wp_doing_ajax() && function_exists('trad_get_matching_header_template_id')) {
        $header_template_id = trad_get_matching_header_template_id();
        if ($header_template_id) {
            $classes[] = 'ta-custom-header-enabled';
        }
    }
    return $classes;
});

//--------------------------Add "Edit Conditions" column with button
add_filter('manage_trad_header_template_posts_columns', function ($columns) {
    $columns['trad_display_conditions'] = __('Display Conditions', 'header-footer-builder-for-elementor');
    return $columns;
});
add_action('manage_trad_header_template_posts_custom_column', function ($column, $post_id) {
    if ($column === 'trad_display_conditions') {
        echo '<button type="button" class="button trad-edit-conditions-button" data-post-id="' . esc_attr($post_id) . '">Edit Conditions</button>';
    }
}, 10, 2);


// ---------------------------------Add "Edit Conditions popup" Add Modal HTML in header//----------------------------------
add_action('admin_footer-edit.php', function () {
    $screen = get_current_screen();
    if ($screen->post_type !== 'trad_header_template') return;
    $pages = get_pages();
    ?>
    <div id="trad-conditions-modal" class="trad-header-popup-overlay" style="display:none;">
        <div class="trad-header-popup-modal">
            <div class="modal-header-style">
                <h2 class="trad-create-header-popup-headline"><?php esc_html_e('Edit Header Conditions', 'header-footer-builder-for-elementor'); ?></h2>
                 <img src="<?php echo esc_url( TA_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_URL . 'assets/images/turbo-logo.png' ); ?>" alt="<?php esc_attr_e('Turbo Addons Logo', 'header-footer-builder-for-elementor'); ?>">
            </div>

            <div class="modal-display-conditions-field-style">
                <input type="hidden" id="trad_conditions_post_id" value="">

                <label><strong>Include Pages:</strong></label>
                <select id="trad_edit_include_pages" multiple style="width:100%; min-height:100px;">
                    <?php foreach ($pages as $page): ?>
                        <option value="<?php echo esc_attr($page->ID); ?>"><?php echo esc_html($page->post_title); ?></option>
                    <?php endforeach; ?>
                </select>
                 <!-- New: Display On -->
                <div class="modal-include-exclude-style">
                    <label><?php esc_html_e('Set Display Condition:', 'header-footer-builder-for-elementor'); ?></label>
                </div>

                <select id="trad_edit_display_targets" multiple>
                    <option value="entire_site"><?php esc_html_e('Entire Site', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_posts"><?php esc_html_e('All Blog Posts', 'header-footer-builder-for-elementor'); ?></option>
                    <option value="all_archives"><?php esc_html_e('All Archive Pages', 'header-footer-builder-for-elementor'); ?></option>

                    <?php if (class_exists('WooCommerce')) : ?>
                        <option value="all_products"><?php esc_html_e('All WooCommerce Products', 'header-footer-builder-for-elementor'); ?></option>
                        <option value="all_woo"><?php esc_html_e('All WooCommerce Pages', 'header-footer-builder-for-elementor'); ?></option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="modal-display-conditions-field-style">
            <label><strong>Exclude Pages:</strong></label>
                <select id="trad_edit_exclude_pages" multiple style="width:100%; min-height:100px;">
                    <?php foreach ($pages as $page): ?>
                        <option value="<?php echo esc_attr($page->ID); ?>"><?php echo esc_html($page->post_title); ?></option>
                    <?php endforeach; ?>
                </select>   
            </div>
            
            <!-- update header display style// -->
             <div class="trad-header-popup-header-style">
                <h3><?php esc_html_e('Header Style', 'header-footer-builder-for-elementor'); ?></h3>
                <div class="trad-style-options">
                    <label><input type="checkbox" id="trad_edit_is_sticky" /> <?php esc_html_e('Make Header Sticky', 'header-footer-builder-for-elementor'); ?></label>
                    <label><input type="checkbox" id="trad_edit_has_animation" /> <?php esc_html_e('Enable Scroll Animation', 'header-footer-builder-for-elementor'); ?></label>
                </div>
            </div>


            <div class="trad-header-popup-actions">
                <div>
                    <button class="button trad-header-creat-edit-button" id="trad-save-condition-edit"><?php esc_html_e('Update', 'header-footer-builder-for-elementor'); ?></button>
                </div>
                <button class="button trad-header-cancel-button" id="trad-cancel-condition-edit"><?php esc_html_e('Cancel', 'header-footer-builder-for-elementor'); ?></button>
            </div>
        </div>
    </div>
    <?php
});

// -------------------Add "Edit Conditions"PHP: Add AJAX Handler
add_action('wp_ajax_trad_get_header_conditions', function () {
    check_ajax_referer('trad_save_conditions_nonce', '_ajax_nonce');
    $post_id = intval($_POST['post_id'] ?? 0);

    if (!$post_id || !current_user_can('edit_post', $post_id)) {
        wp_send_json_error();
    }
    $include = get_post_meta($post_id, '_trad_include_pages', true) ?: [];
    $exclude = get_post_meta($post_id, '_trad_exclude_pages', true) ?: [];
    $is_sticky = (int) get_post_meta($post_id, '_trad_is_sticky', true);
    $has_animation = (int) get_post_meta($post_id, '_trad_has_animation', true);
    $display_targets = get_post_meta($post_id, '_trad_display_targets', true) ?: [];

    wp_send_json_success([
        'include' => $include,
         // @codingStandardsIgnoreLine: Ignoring the performance warning related to `post__not_in`
        'exclude' => $exclude, 
        'is_sticky' => $is_sticky,
        'has_animation' => $has_animation,
        'display_targets' => $display_targets, 
    ]);
});

add_action('wp_ajax_trad_save_header_conditions', function () {
    check_ajax_referer('trad_save_conditions_nonce', '_ajax_nonce');

    if (!current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Permission denied']);
    }

    $post_id = isset( $_POST['post_id'] ) ? intval( wp_unslash( $_POST['post_id'] ) ) : 0;

    $include_pages = array_map('intval', $_POST['include_pages'] ?? []);
    $exclude_pages = array_map('intval', $_POST['exclude_pages'] ?? []);
    $is_sticky = isset($_POST['is_sticky']) ? intval($_POST['is_sticky']) : 0;
    $has_animation = isset($_POST['has_animation']) ? intval($_POST['has_animation']) : 0;
    
    $display_targets = [];
    if ( isset( $_POST['display_targets'] ) && is_array( $_POST['display_targets'] ) ) {
        $display_targets = array_map( 'sanitize_text_field', wp_unslash( $_POST['display_targets'] ) );
    }

    // Save all meta values
    update_post_meta($post_id, '_trad_include_pages', $include_pages);
    update_post_meta($post_id, '_trad_exclude_pages', $exclude_pages);
    update_post_meta($post_id, '_trad_is_sticky', $is_sticky);
    update_post_meta($post_id, '_trad_has_animation', $has_animation);
    update_post_meta($post_id, '_trad_display_targets', $display_targets);

    // Return simple success (JS doesn’t need detailed response)
    wp_send_json_success();
});