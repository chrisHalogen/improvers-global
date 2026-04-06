<?php
/**
 * Template Name: Qhse Template
 */
get_header();
?>

<!-- Page Header -->
    <div class="page-header"
        style="background-image: linear-gradient(rgba(24, 34, 68, 0.8), rgba(24, 34, 68, 0.8)), url('https://improversglobalservices.com/wp-content/uploads/2026/03/hero-general.jpeg'); background-size: cover; background-position: center;">
        <div class="container">
            <h1>Quality, Health, Safety & Environment (QHSE)</h1>
            <p>Committed to adhering to the highest standards of operational excellence.</p>
        </div>
    </div>

    <!-- Content Section -->
    <section class="section">
        <div class="container">
            <div class="grid-2" style="align-items: flex-start;">
                <div>
                    <h2 class="section-title text-left" style="margin-bottom: 2rem;">Our Commitment to QHSE</h2>
                    <p style="font-size: 1.1rem; line-height: 1.8;">At Improvers Global Services Limited, we understand
                        that operations within the upstream and downstream sectors of the oil and gas industry demand
                        flawless execution rooted deeply in safety, efficiency, and quality.</p>
                    <p style="font-size: 1.1rem; line-height: 1.8;">Our focus is squarely set on adhering to the
                        <strong>highest standards of operational excellence</strong>. This means that every service we
                        deliver—from procurement and equipment supply to well integrity and fabrication—is fully
                        compliant with domestic regulations and global industry benchmarks.
                    </p>

                    <div
                        style="margin-top: 3rem; background-color: var(--color-bg-light-gray); padding: 2rem; border-left: 4px solid var(--color-action-orange); border-radius: 4px;">
                        <h3 style="color: var(--color-primary-navy); margin-bottom: 1rem;"><i class="fas fa-certificate"
                                style="color: var(--color-action-orange); margin-right: 10px;"></i> International
                            Procurement Standards</h3>
                        <p>We pride ourselves on an unyielding adherence to quality. Our procurement policies are
                            <strong>consistent with internationally recommended standards</strong>, guaranteeing that we
                            constantly satisfy our clients' needs by providing quality products at timely delivery.
                        </p>
                        <p>To assure optimal functionality and compliance, we maintain robust business relationships
                            with <strong>Original Equipment Manufacturers (OEM)</strong>. This network not only
                            facilitates the prompt delivery of critical materials but ensures authenticity and peak
                            operational reliability across all supply chains.</p>
                    </div>
                </div>

                <div class="grid-2" style="grid-template-columns: 1fr; gap: 2rem;">
                    <img src="https://improversglobalservices.com/wp-content/uploads/2026/03/imp-global-1.jpg" alt="QHSE"
                        style="width: 100%; height: 100%; min-height: 300px; object-fit: cover; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">

                    <div
                        style="background-color: var(--color-primary-navy); color: #fff; padding: 2rem; border-radius: 8px; text-align: center;">
                        <i class="fas fa-shield-alt"
                            style="font-size: 3rem; color: var(--color-action-orange); margin-bottom: 1rem;"></i>
                        <h3 style="color: #fff; font-size: 1.5rem; margin-bottom: 1rem;">Safety & Efficiency First</h3>
                        <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">We deploy our highly experienced and
                            technical staff, equipped with versatile knowledge of the oil and gas and marine operations
                            industry, to evaluate, mitigate risks, and execute safely on every project site.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section section-bg-light"
        style="padding: 4rem 0; text-align: center; border-bottom: 4px solid var(--color-primary-navy);">
        <div class="container">
            <h2 style="font-size: 2.2rem; margin-bottom: 1.5rem; color: var(--color-primary-navy);">Experience
                Operational Excellence</h2>
            <a href="<?php echo esc_url( site_url( '/contact' ) ); ?>" class="btn btn-primary btn-lg">Partner With Us</a>
        </div>
    </section>

    <!-- Footer -->

<?php
get_footer();
