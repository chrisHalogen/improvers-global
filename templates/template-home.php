<?php
/**
 * Template Name: Home Template
 */
get_header();
?>

<!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-content">
        <h1>Excellence in Oil, Gas & Marine Operations</h1>
        <p>A leading provider of specialized support services for upstream and downstream sectors in Nigeria, committed
          to safety, efficiency, and quality.</p>
        <div class="hero-actions">
          <a href="<?php echo esc_url( site_url( '/services' ) ); ?>" class="btn btn-primary">Discover Our Services</a>
          <a href="<?php echo esc_url( site_url( '/contact' ) ); ?>" class="btn btn-secondary">Get in Touch</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Who We Are Summary -->
  <section class="section">
    <div class="container grid-2">
      <div>
        <img src="https://improversglobalservices.com/wp-content/uploads/2026/03/who-we-are-small.jpg"
          alt="Who We Are Showcase"
          style="width: 100%; height: 100%; min-height: 400px; object-fit: cover; border-radius: 8px;">
      </div>
      <div class="about-text">
        <h2 class="section-title text-left">Who We Are</h2>
        <p><strong>Improvers Global Services Limited</strong> is a Nigerian company based in Lagos and Port Harcourt,
          operating since 2016. We are a leading provider of specialized support services to the upstream and downstream
          sectors of the oil and gas industry.</p>
        <p>Our mission is to deliver safe, efficient, and cost-effective solutions that meet the evolving needs of our
          clients while adhering to the highest standards of operational excellence.</p>
        <a href="<?php echo esc_url( site_url( '/about' ) ); ?>" class="btn btn-primary" style="margin-top: 1rem;">Read More About Us</a>
      </div>
    </div>
  </section>

  <!-- Our Services Preview Grid -->
  <section class="section section-bg-light" id="services">
    <div class="container">
      <h2 class="section-title">Our Key Services</h2>
      <div class="grid-3">

        <div class="service-card">
          <div class="service-icon"><i class="fas fa-truck-loading"></i></div>
          <h3>Procurement & Supply Chain Management</h3>
          <p>Providing quality products at timely delivery to constantly satisfy clients' needs with internationally
            recommended standards.</p>
          <a href="<?php echo esc_url( site_url( '/services' ) ); ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="service-card">
          <div class="service-icon"><i class="fas fa-hard-hat"></i></div>
          <h3>Equipment Supply & Rental</h3>
          <p>Specialized oilfield equipment including cranes, compressors, generators, flowlines, and marine operational
            equipment.</p>
          <a href="<?php echo esc_url( site_url( '/services' ) ); ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="service-card">
          <div class="service-icon"><i class="fas fa-ship"></i></div>
          <h3>Logistics & Transportation</h3>
          <p>Reliable movement of personnel, equipment, and materials to operational work locations, including remote
            zones.</p>
          <a href="<?php echo esc_url( site_url( '/services' ) ); ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="service-card">
          <div class="service-icon"><i class="fas fa-oil-well"></i></div>
          <h3>Well Integrity</h3>
          <p>Preliminary review, diagnostic services, data monitoring, compliance documentation, and lifecycle integrity
            management.</p>
          <a href="<?php echo esc_url( site_url( '/services' ) ); ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="service-card">
          <div class="service-icon"><i class="fas fa-tools"></i></div>
          <h3>Maintenance & Tech Support</h3>
          <p>Preventive and corrective maintenance for mechanical, electrical, and instrumentation systems on
            installations.</p>
          <a href="<?php echo esc_url( site_url( '/services' ) ); ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="service-card">
          <div class="service-icon"><i class="fas fa-drafting-compass"></i></div>
          <h3>Engineering & Fabrication</h3>
          <p>Detailed design, engineering deliverables, fabrication scope, quality assurance, control interfaces, and
            standards compliance.</p>
          <a href="<?php echo esc_url( site_url( '/services' ) ); ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>

      </div>
      <div style="text-align: center; margin-top: 3rem;">
        <a href="<?php echo esc_url( site_url( '/services' ) ); ?>" class="btn btn-primary">See All Services</a>
      </div>
    </div>
  </section>

  <!-- Vision & Mission Feature -->
  <section class="section">
    <div class="container grid-2" style="align-items: stretch;">
      <div style="background-color: var(--color-primary-navy); color: #fff; padding: 3rem; border-radius: 8px;">
        <h3 style="color: #fff; font-size: 2rem; margin-bottom: 1rem;"><i class="fas fa-eye"
            style="color: var(--color-action-orange); margin-right: 10px;"></i> Our Vision</h3>
        <p style="font-size: 1.1rem; opacity: 0.9;">To become Nigeria’s leading oil and gas industry support company
          with a global presence providing quality service to customers.</p>
      </div>
      <div style="background-color: var(--color-action-orange); color: #fff; padding: 3rem; border-radius: 8px;">
        <h3 style="color: #fff; font-size: 2rem; margin-bottom: 1rem;"><i class="fas fa-bullseye"
            style="color: var(--color-primary-navy); margin-right: 10px;"></i> Our Mission</h3>
        <p style="font-size: 1.1rem; opacity: 0.9;">To be the fastest-growing oil and gas and marine support services
          company delivering quality service, delighting customers with competitive prices and best practices.</p>
      </div>
    </div>
  </section>

  <!-- Footer CTA -->
  <section class="section section-bg-light"
    style="padding: 5rem 0; text-align: center; border-bottom: 4px solid var(--color-action-orange);">
    <div class="container">
      <h2 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--color-primary-navy);">Ready to Work With Us?</h2>
      <p
        style="font-size: 1.2rem; color: var(--color-text-muted); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
        Contact our team today to discuss how our specialized support services can drive efficiency and safety in your
        operations.</p>
      <a href="<?php echo esc_url( site_url( '/contact' ) ); ?>" class="btn btn-primary btn-lg">Contact Us Now</a>
    </div>
  </section>

  <!-- Footer -->

<?php
get_footer();
