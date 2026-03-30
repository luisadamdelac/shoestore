<?php
/**
 * Shoestore Theme Functions - Enhanced for full features
 */

// Enqueue styles and scripts
function shoestore_scripts() {
    wp_enqueue_style( 'shoestore-style', get_stylesheet_uri(), array(), '1.1' );
    
    // Template CSS already imported in style.css, but enqueue additional if needed
    wp_enqueue_style( 'shoestore-bootstrap', get_template_directory_uri() . '/css/bootstrap.min.css', array(), '1.0' );
    
    // All template JS
    $js_files = array(
        'jquery.min.js',
        'popper.min.js',
        'bootstrap.min.js',
        'jquery.easing.1.3.js',
        'jquery.waypoints.min.js',
        'jquery.flexslider-min.js',
        'owl.carousel.min.js',
        'jquery.magnific-popup.min.js',
        'magnific-popup-options.js',
        'bootstrap-datepicker.js',
        'jquery.stellar.min.js',
        'main.js',
        'google_map.js'
    );
    foreach ( $js_files as $js ) {
        $handle = 'shoestore-' . str_replace( array('.min.js', '.js'), '', $js );
        wp_enqueue_script( $handle, get_template_directory_uri() . '/js/' . $js, array('jquery'), '1.1', true );
    }
}
add_action( 'wp_enqueue_scripts', 'shoestore_scripts' );

// Navigation menus
function shoestore_register_menus() {
    register_nav_menus( array(
        'primary' => 'Primary Menu',
    ) );
}
add_action( 'init', 'shoestore_register_menus' );

// Shoes Custom Post Type
function create_shoes_cpt() {
    $labels = array(
        'name' => 'Shoes',
        'singular_name' => 'Shoe',
        'menu_name' => 'Shoes',
        'add_new' => 'Add New Shoe',
        'add_new_item' => 'Add New Shoe',
        'edit_item' => 'Edit Shoe',
        'new_item' => 'New Shoe',
        'view_item' => 'View Shoe',
        'all_items' => 'All Shoes',
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array( 'slug' => 'shoes' ),
        'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
'menu_icon' => 'dashicons-products',
        'show_in_rest' => true,
        'menu_position' => 5,
    );
    register_post_type( 'shoes', $args );

    register_taxonomy( 'shoe_category', 'shoes', array(
        'hierarchical' => true,
        'label' => 'Shoe Categories',
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array( 'slug' => 'shoe-category' ),
    ) );
}
add_action( 'init', 'create_shoes_cpt' );

// Enhanced Price metabox with better UI
function add_shoe_price_meta_box() {
    add_meta_box( 
        'shoe_price',
        'Shoe Price',
        'shoe_price_callback',
        'shoes',
        'side',
        'high'
    );
}
add_action( 'add_meta_boxes', 'add_shoe_price_meta_box' );

function shoe_price_callback( $post ) {
    wp_nonce_field( 'save_shoe_price', 'shoe_price_nonce' );
    $price = get_post_meta( $post->ID, '_shoe_price', true );
    ?>
    <p>
        <label for="shoe_price">Price ($):</label>
        <input type="number" step="0.01" name="shoe_price" id="shoe_price" value="<?php echo esc_attr( $price ); ?>" style="width:100%;" />
    </p>
    <?php
}

function save_shoe_price( $post_id ) {
    if ( ! isset( $_POST['shoe_price_nonce'] ) || ! wp_verify_nonce( $_POST['shoe_price_nonce'], 'save_shoe_price' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    if ( isset( $_POST['shoe_price'] ) ) {
        update_post_meta( $post_id, '_shoe_price', sanitize_text_field( $_POST['shoe_price'] ) );
    }
}
add_action( 'save_post', 'save_shoe_price' );

// Theme support
add_theme_support( 'title-tag' );
add_theme_support( 'post-thumbnails' );
add_theme_support( 'custom-logo', array(
    'height' => 100,
    'width'  => 400,
    'flex-height' => true,
    'flex-width'  => true,
) );
add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );

// Image sizes for shoes
add_image_size( 'shoe-thumb', 300, 300, true );
add_image_size( 'shoe-large', 600, 600, true );

// Custom walker for Bootstrap nav (simple version)
class Shoestore_Walker_Nav extends Walker_Nav_Menu {
    function start_lvl( &$output, $depth = 0, $args = array() ) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
    }
}

// Body classes
function shoestore_body_classes( $classes ) {
    if ( is_singular( 'shoes' ) ) {
        $classes[] = 'single-shoe';
    }
    return $classes;
}
add_filter( 'body_class', 'shoestore_body_classes' );

// Template JS initializations
function shoestore_footer_js() { ?>
<script>
jQuery(document).ready(function($) {
    // Flexslider hero
    $('.flexslider').flexslider({
        animation: "slide",
        slideshowSpeed: 5000,
        directionNav: true,
        controlNav: true
    });
    
    // Promo slider owl
    $('.owl-carousel2').owlCarousel({
        loop: true,
        margin: 10,
        nav: false,
        dots: true,
        autoplay: true,
        autoplayTimeout: 4000,
        responsive: {0:{items:1}, 600:{items:2}, 1000:{items:2}}
    });
    
    // Product gallery owl
    $('.owl-carousel3').owlCarousel({
        loop: true,
        margin: 10,
        nav: true,
        dots: true,
        responsive: {0:{items:1}, 600:{items:3}}
    });
    
    // Gototop
    $('.js-gotop').on('click', function(){
        $('html, body').animate({scrollTop: 0}, 500);
        return false;
    });
    
    // Loader hide after load
    $(window).on('load', function() {
        $('.colorlib-loader').fadeOut('slow');
    });
});
</script>
<?php }
add_action( 'wp_footer', 'shoestore_footer_js', 99 );

// Excerpt length
function shoestore_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'shoestore_excerpt_length' );

// Pagination for archives
function shoestore_pagination() {
    global $wp_query;
    $big = 999999999;
    echo paginate_links( array(
        'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
        'format' => '?paged=%#%',
        'current' => max( 1, get_query_var('paged') ),
        'total' => $wp_query->max_num_pages,
        'type'  => 'list',
        'prev_text' => '&laquo;',
        'next_text' => '&raquo;',
    ) );
} ?>
