<?php
function hid_theme_render_monitor_page() {
    $pages_to_check = array(
        'Home' => 'template-home.php',
        'About' => 'template-about.php',
        'Services' => 'template-services.php',
        'QHSE' => 'template-qhse.php',
        'Contact' => 'template-contact.php',
        'Privacy Policy' => 'template-privacy.php',
    );

    $menus_to_check = array(
        'Header Menu Desktop and Mobile' => 'header_menu',
        'Footer Menu Pages' => 'footer_pages',
        'Footer Menu Other Links' => 'footer_links'
    );

    ?>
    <div class="wrap">
        <h1>Theme Monitoring</h1>
        <p>This table audits and monitors the presence of essential WordPress site structures.</p>

        <h2>Pages & Templates</h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Page Title</th>
                    <th>Presence</th>
                    <th>Template Assigned</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $pages_to_check as $title => $template ) : 
                    $page = get_page_by_title( $title );
                    $is_present = isset( $page->ID );
                    $assigned_template = $is_present ? get_post_meta( $page->ID, '_wp_page_template', true ) : false;
                    $is_correct_template = ( $assigned_template === 'templates/' . $template );
                ?>
                <tr>
                    <td><strong><?php echo esc_html( $title ); ?></strong></td>
                    <td>
                        <?php if ( $is_present ) : ?>
                            <span style="color: green;"><span class="dashicons dashicons-yes-alt"></span> Present (ID: <?php echo $page->ID; ?>)</span>
                        <?php else : ?>
                            <span style="color: red;"><span class="dashicons dashicons-dismiss"></span> Missing</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ( $is_correct_template ) : ?>
                            <span style="color: green;"><span class="dashicons dashicons-yes-alt"></span> Correct (<?php echo esc_html( $template ); ?>)</span>
                        <?php else : ?>
                            <span style="color: red;"><span class="dashicons dashicons-dismiss"></span> Incorrect / Missing</span>
                            <?php if ($assigned_template) echo '<br><em>Currently: ' . esc_html( $assigned_template ) . '</em>'; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Menus & Locations</h2>
        <table class="wp-list-table widefat fixed striped" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th>Menu Name</th>
                    <th>Presence</th>
                    <th>Location Assigned</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $locations = get_theme_mod( 'nav_menu_locations' );
                if( ! is_array( $locations ) ) $locations = array();

                foreach ( $menus_to_check as $title => $location ) : 
                    $menu = wp_get_nav_menu_object( $title );
                    $is_present = $menu ? true : false;
                    $is_assigned = ( isset($locations[$location]) && $locations[$location] == ( $menu ? $menu->term_id : 0 ) );
                ?>
                <tr>
                    <td><strong><?php echo esc_html( $title ); ?></strong></td>
                    <td>
                        <?php if ( $is_present ) : ?>
                            <span style="color: green;"><span class="dashicons dashicons-yes-alt"></span> Present</span>
                        <?php else : ?>
                            <span style="color: red;"><span class="dashicons dashicons-dismiss"></span> Missing</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ( $is_assigned ) : ?>
                            <span style="color: green;"><span class="dashicons dashicons-yes-alt"></span> Assigned to '<?php echo esc_html( $location ); ?>'</span>
                        <?php else : ?>
                            <span style="color: red;"><span class="dashicons dashicons-dismiss"></span> Not Assigned</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}
