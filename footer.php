  <!-- Footer -->
  <footer class="site-footer">
    <div class="container footer-grid">

      <!-- 1. About Column -->
      <div class="footer-widget">
        <h3>About Us</h3>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img src="https://improversglobalservices.com/wp-content/uploads/2026/03/imp-glb-logo.png" alt="Logo"
            style="max-height: 40px; margin-bottom: 1rem; filter: brightness(0) invert(1);">
        </a>
        <p>Improvers Global Services Limited is a Nigerian company based in Lagos and Port Harcourt. We deliver safe,
          efficient, and cost-effective solutions for the oil and gas marine industry.</p>
      </div>

      <!-- 2. Pages Menu -->
      <div class="footer-widget">
        <h3>Pages</h3>
        <?php
          wp_nav_menu( array(
              'theme_location' => 'footer_pages',
              'container'      => false,
              'menu_class'     => 'footer-links',
              'fallback_cb'    => false,
          ) );
        ?>
      </div>

      <!-- 3. Other Links Menu -->
      <div class="footer-widget">
        <h3>Other Links</h3>
        <?php
          wp_nav_menu( array(
              'theme_location' => 'footer_links',
              'container'      => false,
              'menu_class'     => 'footer-links',
              'fallback_cb'    => false,
          ) );
        ?>
      </div>

      <!-- 4. Social Media -->
      <div class="footer-widget">
        <h3>Social Media</h3>
        <p style="margin-bottom: 1rem;">Follow us on social media for updates and news.</p>
        <div class="footer-socials">
          <?php 
            $fb = get_option('hid_theme_social_fb', 'https://facebook.com');
            $tw = get_option('hid_theme_social_tw', 'https://twitter.com');
            $li = get_option('hid_theme_social_li', 'https://linkedin.com');
          ?>
          <a href="<?php echo esc_url($fb); ?>" aria-label="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="<?php echo esc_url($tw); ?>" aria-label="Twitter" target="_blank"><i class="fab fa-twitter"></i></a>
          <a href="<?php echo esc_url($li); ?>" aria-label="LinkedIn" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <div class="container">
        <p>&copy; <?php echo date('Y'); ?> Improvers Global Services Limited. All Rights Reserved. Crafted by <a
            href="https://halogeniusideas.com" target="_blank">Halogenius Ideas</a>.</p>
      </div>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>

</html>
