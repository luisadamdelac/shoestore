<?php
/**
 * Shoestore Theme Functions - COMPLETE PROFESSIONAL VERSION
 */

// ==================== THEME SETUP ====================
function shoestore_theme_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'gallery', 'caption'));
    add_theme_support('custom-logo');
    add_theme_support('custom-background');
}
add_action('after_setup_theme', 'shoestore_theme_setup');

// ==================== CUSTOM POST TYPE: SHOES ====================
function create_shoes_post_type() {
    $labels = array(
        'name' => 'Shoes',
        'singular_name' => 'Shoe',
        'menu_name' => 'Shoes',
        'add_new' => 'Add New Shoe',
        'add_new_item' => 'Add New Shoe',
        'edit_item' => 'Edit Shoe',
        'new_item' => 'New Shoe',
        'view_item' => 'View Shoe',
        'search_items' => 'Search Shoes',
        'not_found' => 'No shoes found',
        'not_found_in_trash' => 'No shoes found in trash',
    );
    
    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'shoes'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-carrot',
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'comments'),
    );
    
    register_post_type('shoes', $args);
    
    // Shoe Categories Taxonomy
    register_taxonomy('shoe_category', 'shoes', array(
        'labels' => array(
            'name' => 'Shoe Categories',
            'singular_name' => 'Shoe Category',
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'shoe-category'),
    ));
}
add_action('init', 'create_shoes_post_type', 0);

// Flush rewrite rules on theme activation to ensure custom post types are recognized
function shoestore_flush_rewrite_rules() {
    create_shoes_post_type(); // Ensure the post type is registered before flushing
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'shoestore_flush_rewrite_rules');

// ==================== ENQUEUE SCRIPTS/STYLES ====================
function shoestore_scripts() {
    wp_enqueue_style('shoestore-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css');
    wp_enqueue_style('shoestore-style', get_stylesheet_uri());
    wp_enqueue_script('jquery');
    wp_enqueue_script('shoestore-bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js', array('jquery'), false, true);
}
add_action('wp_enqueue_scripts', 'shoestore_scripts');

// ==================== CONTACT FORM HANDLER ====================
add_action('admin_post_shoestore_contact', 'shoestore_handle_contact');
add_action('admin_post_nopriv_shoestore_contact', 'shoestore_handle_contact');

function shoestore_handle_contact() {
    // Security check
    if (!wp_verify_nonce($_POST['contact_nonce'], 'shoestore_contact_form')) {
        wp_die(__('Security check failed', 'shoestore'));
    }
    
    $name = sanitize_text_field($_POST['contact_name']);
    $email = sanitize_email($_POST['contact_email']);
    $message = sanitize_textarea_field($_POST['contact_message']);
    
    // Admin email
    $to = get_option('admin_email');
    $subject = sprintf(__('New Contact from %s - Shoestore', 'shoestore'), $name);
    $body = sprintf(
        "New contact form submission:\n\n" .
        "Name: %s\n" .
        "Email: %s\n" .
        "Phone: 09641614359\n" .
        "Message:\n%s\n\n" .
        "-- Shoestore Contact Form",
        $name, $email, $message
    );
    
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: Shoestore Contact <noreply@' . parse_url(home_url(), PHP_URL_HOST) . '>'
    );
    
    $sent = wp_mail($to, $subject, $body, $headers);
    
    $redirect_url = wp_get_referer();
    if ($sent) {
        $redirect_url = add_query_arg('success', '1', $redirect_url);
    } else {
        $redirect_url = add_query_arg('error', '1', $redirect_url);
    }
    
    wp_redirect($redirect_url);
    exit;
}

// ==================== CUSTOM MENUS ====================
function shoestore_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'shoestore'),
        'footer' => __('Footer Menu', 'shoestore'),
    ));
}
add_action('init', 'shoestore_menus');

// ==================== CUSTOM EXCERPT ====================
function shoestore_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'shoestore_excerpt_length');

// ==================== SIDEBARS/WIDGETS ====================
function shoestore_widgets_init() {
    register_sidebar(array(
        'name' => __('Footer Column 1', 'shoestore'),
        'id' => 'footer-1',
        'description' => __('Widgets in this area will be shown in the first column in the footer.', 'shoestore'),
        'before_widget' => '<div class="f-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Column 2', 'shoestore'),
        'id' => 'footer-2',
        'description' => __('Widgets in this area will be shown in the second column in the footer.', 'shoestore'),
        'before_widget' => '<div class="f-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'shoestore_widgets_init');

// ==================== CUSTOM POST THUMBNAIL SIZES ====================
add_image_size('shoe-thumb', 300, 400, true);
add_image_size('shoe-single', 800, 1066, true);

// ==================== ADMIN CUSTOM FIELDS ====================
function shoestore_shoe_meta_boxes() {
    add_meta_box('shoe_price', 'Shoe Price', 'shoestore_price_callback', 'shoes', 'normal', 'high');
    add_meta_box('shoe_sizes', 'Available Sizes', 'shoestore_sizes_callback', 'shoes', 'normal', 'default');
    add_meta_box('shoe_images', 'Product Images', 'shoestore_images_callback', 'shoes', 'normal', 'default');
}
add_action('add_meta_boxes', 'shoestore_shoe_meta_boxes');

function shoestore_price_callback($post) {
    wp_nonce_field('shoestore_shoe_meta', 'shoestore_shoe_nonce');
    $price = get_post_meta($post->ID, '_shoe_price', true);
    echo '<input type="number" step="0.01" name="shoe_price" value="' . esc_attr($price) . '" style="width:100%; font-size:20px;" placeholder="e.g. 89.99">';
}

function shoestore_sizes_callback($post) {
    $sizes = get_post_meta($post->ID, 'shoe_sizes', true);
    $sizes = is_array($sizes) ? $sizes : array();
    echo '<label>Sizes (comma separated): </label><br>';
    echo '<input type="text" name="shoe_sizes" value="' . esc_attr(implode(',', $sizes)) . '" style="width:100%;" placeholder="7,7.5,8,8.5,9,9.5,10,10.5,11,11.5,12">';
}

function shoestore_images_callback($post) {
    $images = get_post_meta($post->ID, 'shoe_images', true);
    $images = is_array($images) ? $images : array();
    echo '<label>Gallery Images (URLs):</label><br>';
    foreach ($images as $index => $img) {
        echo '<input type="url" name="shoe_images[]" value="' . esc_url($img) . '" style="width:100%; margin-bottom:5px;"><br>';
    }
    echo '<button type="button" onclick="addImageField()">Add Image URL</button>';
    echo '<script>
        function addImageField() {
            const div = document.createElement("div");
            div.innerHTML = \'<input type="url" name="shoe_images[]" placeholder="Image URL" style="width:100%; margin-bottom:5px;"><br>\';
            document.querySelector("#shoe_images .inside").appendChild(div.firstChild);
        }
    </script>';
}

function shoestore_save_shoe_meta($post_id) {
    if (!isset($_POST['shoestore_shoe_nonce']) || !wp_verify_nonce($_POST['shoestore_shoe_nonce'], 'shoestore_shoe_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    
    if (isset($_POST['shoe_price'])) {
        update_post_meta($post_id, '_shoe_price', sanitize_text_field($_POST['shoe_price']));
    }
    
    if (isset($_POST['shoe_sizes'])) {
        $sizes = array_map('trim', explode(',', $_POST['shoe_sizes']));
        update_post_meta($post_id, 'shoe_sizes', $sizes);
    }
    
    if (isset($_POST['shoe_images']) && is_array($_POST['shoe_images'])) {
        $images = array_filter(array_map('esc_url_raw', $_POST['shoe_images']));
        update_post_meta($post_id, 'shoe_images', $images);
    }
}
add_action('save_post', 'shoestore_save_shoe_meta');

// ==================== ADMIN STYLES ====================
function shoestore_admin_styles() {
    echo '<style>
        #shoe_price input { background: #f8f9fa; border: 2px solid #007cba; padding: 10px; }
        #shoe_sizes input { font-size: 14px; }
    </style>';
}
add_action('admin_head', 'shoestore_admin_styles');
