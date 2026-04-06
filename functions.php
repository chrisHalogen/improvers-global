<?php
/**
 * Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Basic Theme Setup
function hid_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    // Register Menus
    register_nav_menus( array(
        'header_menu' => __( 'Header Menu Desktop and Mobile', 'hid-theme-imp-global' ),
        'footer_pages' => __( 'Footer Menu Pages', 'hid-theme-imp-global' ),
        'footer_links' => __( 'Footer Menu Other Links', 'hid-theme-imp-global' ),
    ) );
}
add_action( 'after_setup_theme', 'hid_theme_setup' );

// Enqueue Scripts and Styles
function hid_theme_scripts() {
    // Fonts
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap', array(), null );
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

    // Main Theme CSS
    wp_enqueue_style( 'hid-theme-style', get_template_directory_uri() . '/html-templates/css/style.css', array(), '1.0.0' );
    
    // Admin Bar Offset Custom CSS for frontend
    if ( is_admin_bar_showing() ) {
        wp_add_inline_style( 'hid-theme-style', '
            body.admin-bar .site-header { top: 32px; }
            @media screen and (max-width: 782px) { body.admin-bar .site-header { top: 46px; } }
        ' );
    }

    // JS
    wp_enqueue_script( 'hid-theme-script', get_template_directory_uri() . '/html-templates/js/script.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'hid_theme_scripts' );

// Add active class to current menu item
function hid_theme_nav_menu_css_class( $classes, $item, $args ) {
    if ( in_array( 'current-menu-item', $classes ) || in_array( 'current-page-ancestor', $classes ) ) {
        $classes[] = 'active';
    }
    return $classes;
}
add_filter( 'nav_menu_css_class', 'hid_theme_nav_menu_css_class', 10, 3 );


// --- Custom Admin Menus ---

function hid_theme_register_admin_menus() {
    add_menu_page(
        'HID Theme Options',      // Page title
        'HID THEME',              // Menu title
        'manage_options',         // Capability
        'hid-theme-options',      // Menu slug
        'hid_theme_redirect_to_init', // Function
        'dashicons-layout',       // Icon
        2                         // Position
    );

    add_submenu_page(
        'hid-theme-options',
        'Initialization',
        'Initialization',
        'manage_options',
        'hid-theme-init',
        'hid_theme_render_init_page'
    );

    add_submenu_page(
        'hid-theme-options',
        'Monitoring',
        'Monitoring',
        'manage_options',
        'hid-theme-monitor',
        'hid_theme_render_monitor_page'
    );

    add_submenu_page(
        'hid-theme-options',
        'Settings',
        'Settings',
        'manage_options',
        'hid-theme-settings',
        'hid_theme_render_settings_page'
    );

    // Remove the automatically created root submenu link
    remove_submenu_page( 'hid-theme-options', 'hid-theme-options' );
}
add_action( 'admin_menu', 'hid_theme_register_admin_menus' );

function hid_theme_redirect_to_init() {
    echo '<script>window.location.href="'.admin_url('admin.php?page=hid-theme-init').'";</script>';
}

// Include admin pages logic
require_once get_template_directory() . '/includes/admin-init-page.php';
require_once get_template_directory() . '/includes/admin-monitor-page.php';
require_once get_template_directory() . '/includes/admin-settings-page.php';
