<?php
/**
 * Template Name: About Template
 */
get_header();
?>

<!-- Page Header -->
    <div class="page-header"
        style="background-image: linear-gradient(rgba(24, 34, 68, 0.8), rgba(24, 34, 68, 0.8)), url('https://improversglobalservices.com/wp-content/uploads/2026/03/hero-general.jpeg'); background-size: cover; background-position: center;">
        <div class="container">
            <h1>About Us</h1>
            <p>Discover who we are and what drives our operational excellence.</p>
        </div>
    </div>

    <!-- Who We Are / Origin Story -->
    <section class="section">
        <div class="container">
            <div class="grid-2">
                <div>
                    <h2 class="section-title text-left" style="margin-bottom: 2rem;">Who We Are</h2>
                    <p><strong>Improvers Global Services Limited</strong> is a Nigerian company based in Lagos and Port
                        Harcourt, Nigeria operating since 2016. We are a leading provider of specialized support
                        services to the upstream and downstream sectors of the oil and gas industry.</p>
                    <p>Our mission is to deliver safe, efficient, and cost-effective solutions that meet the evolving
                        needs of our clients while adhering to the highest standards of operational excellence.</p>

                    <h3
                        style="color: var(--color-action-orange); font-size: 1.5rem; margin-top: 2.5rem; margin-bottom: 1rem;">
                        Our Origin Story</h3>
                    <p>Prior to our current corporate identity, the key personnel of this firm operated under the
                        business name <strong>Improvers Limited</strong> between 2012 and 2016. This rich history
                        provided the foundational expertise and industry knowledge that has propelled our successful
                        operations today as Improvers Global Services Limited.</p>
                </div>

                <div>
                    <img src="https://improversglobalservices.com/wp-content/uploads/2026/03/about-small.jpg" alt="Who We Are"
                        style="width: 100%; height: 100%; min-height: 450px; object-fit: cover; border-radius: 8px; box-shadow: -15px -15px 0px var(--color-action-orange);">
                </div>
            </div>
        </div>
    </section>

    <!-- Vision, Mission and Core Commitments -->
    <section class="section section-bg-light">
        <div class="container">
            <div class="grid-3">

                <div class="service-card" style="text-align: center;">
                    <div class="service-icon"><i class="fas fa-eye"></i></div>
                    <h3 style="color: var(--color-primary-navy);">Our Vision</h3>
                    <p>Improvers Global Services Limited has a vision to become Nigeria’s leading oil and gas industry
                        support company with a global presence providing quality service to customers.</p>
                </div>

                <div class="service-card"
                    style="text-align: center; border-color: var(--color-action-orange); background-color: var(--color-primary-navy); color: #fff;">
                    <div class="service-icon" style="color: #fff;"><i class="fas fa-bullseye"></i></div>
                    <h3 style="color: #fff;">Our Mission</h3>
                    <p style="color: #ccc;">Improvers Global Services Limited delights its customers with quality
                        services at competitive prices and best practices; our mission is to be the fastest growing oil
                        and gas and marine support services company delivering quality service to the client.</p>
                </div>

                <div class="service-card" style="text-align: center;">
                    <div class="service-icon"><i class="fas fa-handshake"></i></div>
                    <h3 style="color: var(--color-primary-navy);">Core Commitments</h3>
                    <p>We work as a team, committed to honesty, integrity, transparency, and mutual trust creating
                        employee pride in every project we undertake.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section" style="padding: 4rem 0; text-align: center;">
        <div class="container">
            <h2 style="color: var(--color-primary-navy); font-size: 2.5rem; margin-bottom: 2rem;">Ready to Accelerate
                Your Operations?</h2>
            <a href="<?php echo esc_url( site_url( '/contact' ) ); ?>" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 3rem;">Contact Us
                Today</a>
        </div>
    </section>

    <!-- Footer -->

<?php
get_footer();
