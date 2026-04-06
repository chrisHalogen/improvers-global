<?php
function hid_theme_render_init_page() {
    $message = '';
    
    // Process form submission
    if ( isset( $_POST['hid_theme_initialize'] ) ) { // phpcs:ignore
        // 1. Create Pages and Assign Templates
        $pages = array(
            'Home' => 'template-home.php',
            'About' => 'template-about.php',
            'Services' => 'template-services.php',
            'QHSE' => 'template-qhse.php',
            'Contact' => 'template-contact.php',
            'Privacy Policy' => 'template-privacy.php',
        );

        $page_ids = array();

        foreach ( $pages as $title => $template ) {
            $page_check = get_page_by_title( $title );
            if ( ! isset( $page_check->ID ) ) {
                $page_id = wp_insert_post( array(
                    'post_title'     => $title,
                    'post_status'    => 'publish',
                    'post_type'      => 'page',
                ) );
                $page_ids[$title] = $page_id;
            } else {
                $page_ids[$title] = $page_check->ID;
            }

            // Assign Template
            update_post_meta( $page_ids[$title], '_wp_page_template', 'templates/' . $template );
        }

        // 2. Set Home Page as Front Page
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $page_ids['Home'] );

        // 3. Create Menus and Assign Pages
        $locations = get_theme_mod('nav_menu_locations');
        if ( !is_array($locations) ) $locations = array();

        // Header Menu
        $menu_name = 'Header Menu Desktop and Mobile';
        $menu_exists = wp_get_nav_menu_object( $menu_name );
        if ( ! $menu_exists ) {
            $menu_id = wp_create_nav_menu($menu_name);
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Home', 'menu-item-object-id' => $page_ids['Home'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'About', 'menu-item-object-id' => $page_ids['About'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Services', 'menu-item-object-id' => $page_ids['Services'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'QHSE', 'menu-item-object-id' => $page_ids['QHSE'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Contact', 'menu-item-object-id' => $page_ids['Contact'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            
            $locations['header_menu'] = $menu_id;
        }

        // Footer Pages Menu
        $footer_pages_name = 'Footer Menu Pages';
        $footer_pages_exists = wp_get_nav_menu_object( $footer_pages_name );
        if ( ! $footer_pages_exists ) {
            $menu_id = wp_create_nav_menu($footer_pages_name);
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Home', 'menu-item-object-id' => $page_ids['Home'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'About', 'menu-item-object-id' => $page_ids['About'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Services', 'menu-item-object-id' => $page_ids['Services'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'QHSE', 'menu-item-object-id' => $page_ids['QHSE'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Contact', 'menu-item-object-id' => $page_ids['Contact'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            
            $locations['footer_pages'] = $menu_id;
        }

        // Footer Other Links Menu
        $footer_links_name = 'Footer Menu Other Links';
        $footer_links_exists = wp_get_nav_menu_object( $footer_links_name );
        if ( ! $footer_links_exists ) {
            $menu_id = wp_create_nav_menu($footer_links_name);
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Privacy Policy', 'menu-item-object-id' => $page_ids['Privacy Policy'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Who We Are', 'menu-item-object-id' => $page_ids['About'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'Get in Touch', 'menu-item-object-id' => $page_ids['Contact'], 'menu-item-object' => 'page', 'menu-item-status' => 'publish', 'menu-item-type' => 'post_type'));
            
            $locations['footer_links'] = $menu_id;
        }

        // Apply Menu Locations
        set_theme_mod('nav_menu_locations', $locations);

        $message = '<div class="notice notice-success is-dismissible"><p>Initialization Complete! Pages, Templates, and Menus have been correctly mapped.</p></div>';
    }

    ?>
    <div class="wrap">
        <h1>Theme Initialization</h1>
        <?php echo $message; ?>
        
        <div class="card" style="max-width: 600px; padding: 20px; margin-top: 20px;">
            <h3>Setup the Site Environment</h3>
            <p>Clicking the button below will automatically:</p>
            <ul style="list-style-type: disc; margin-left: 20px;">
                <li>Create all required site pages (Home, About, Services, etc.)</li>
                <li>Assign the respective custom templates from the Theme to those pages</li>
                <li>Set the Home page as the static Front Page of the site</li>
                <li>Create the predefined Menus and assign them to their corresponding locations</li>
            </ul>
            <form method="post" action="">
                <?php submit_button('Initialize Site', 'primary', 'hid_theme_initialize', false); ?>
            </form>
        </div>
    </div>
    <?php
}
