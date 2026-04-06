<?php
// Settings page
function hid_theme_render_settings_page() {
    if ( isset( $_POST['hid_theme_submit_settings'] ) ) { // phpcs:ignore
        // Save options
        update_option( 'hid_theme_social_fb', sanitize_text_field( $_POST['hid_theme_social_fb'] ) );
        update_option( 'hid_theme_social_tw', sanitize_text_field( $_POST['hid_theme_social_tw'] ) );
        update_option( 'hid_theme_social_li', sanitize_text_field( $_POST['hid_theme_social_li'] ) );
        update_option( 'hid_theme_contact_lagos', sanitize_textarea_field( $_POST['hid_theme_contact_lagos'] ) );
        update_option( 'hid_theme_contact_ph', sanitize_textarea_field( $_POST['hid_theme_contact_ph'] ) );
        update_option( 'hid_theme_contact_email', sanitize_email( $_POST['hid_theme_contact_email'] ) );
        update_option( 'hid_theme_contact_phone', sanitize_text_field( $_POST['hid_theme_contact_phone'] ) );
        echo '<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>';
    }

    $fb = get_option( 'hid_theme_social_fb', 'https://facebook.com/' );
    $tw = get_option( 'hid_theme_social_tw', 'https://twitter.com/' );
    $li = get_option( 'hid_theme_social_li', 'https://linkedin.com/' );
    $lagos = get_option( 'hid_theme_contact_lagos', 'Victoria Bay Estate, Lekki, Lagos State, Nigeria' );
    $ph = get_option( 'hid_theme_contact_ph', '7, Grace Crescent, Royal Estate off Odili road, Port Harcourt, River State, Nigeria' );
    $email = get_option( 'hid_theme_contact_email', 'info@improversglobalservices.com' );
    $phone = get_option( 'hid_theme_contact_phone', '+234 812 575 5306' );

    ?>
    <div class="wrap">
        <h1>Theme Settings</h1>
        <form method="post" action="">
            <table class="form-table">
                <tr>
                    <th scope="row">Lagos Office Address</th>
                    <td><textarea name="hid_theme_contact_lagos" rows="3" cols="50"><?php echo esc_textarea( $lagos ); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row">Port Harcourt Office Address</th>
                    <td><textarea name="hid_theme_contact_ph" rows="3" cols="50"><?php echo esc_textarea( $ph ); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row">Email Address</th>
                    <td><input type="email" name="hid_theme_contact_email" value="<?php echo esc_attr( $email ); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Phone Number</th>
                    <td><input type="text" name="hid_theme_contact_phone" value="<?php echo esc_attr( $phone ); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Facebook Link</th>
                    <td><input type="url" name="hid_theme_social_fb" value="<?php echo esc_attr( $fb ); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Twitter Link</th>
                    <td><input type="url" name="hid_theme_social_tw" value="<?php echo esc_attr( $tw ); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">LinkedIn Link</th>
                    <td><input type="url" name="hid_theme_social_li" value="<?php echo esc_attr( $li ); ?>" class="regular-text" /></td>
                </tr>
            </table>
            <?php submit_button( 'Save Settings', 'primary', 'hid_theme_submit_settings' ); ?>
        </form>
    </div>
    <?php
}
