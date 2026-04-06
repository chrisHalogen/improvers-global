<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title( '|', true, 'right' ); ?><?php bloginfo('name'); ?></title>
  <meta name="description"
    content="Improvers Global Services Limited is a leading provider of specialized support services to the upstream and downstream sectors of the oil and gas industry.">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <!-- Header -->
  <header class="site-header">
    <div class="container nav-container">
      <div class="logo">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img src="https://improversglobalservices.com/wp-content/uploads/2026/03/imp-glb-logo.png"
            alt="<?php bloginfo('name'); ?> Logo">
        </a>
      </div>

      <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
      </div>

      <nav class="main-nav">
        <?php
          wp_nav_menu( array(
              'theme_location' => 'header_menu',
              'container'      => false,
              'menu_class'     => '',
              'fallback_cb'    => false,
          ) );
        ?>
      </nav>

      <div class="header-socials">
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
  </header>
