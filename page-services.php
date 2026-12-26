<?php
/*
Template Name: Services Page
*/

get_header();
?>

<main class="services-page">
    <section class="services-hero">
        <div class="container">
            <p class="eyebrow"><span></span> What we do</p>
            <h1>Services built for <em>lasting success</em></h1>
            <p class="services-intro">
                JAS Corporate delivers practical, dependable solutions that help organisations operate confidently,
                strengthen their teams and achieve sustainable growth.
            </p>
        </div>
    </section>

    <section class="services-list section-padding">
        <div class="container">
            <article class="service-card">
                <div class="service-number">01</div>
                <div class="service-content">
                    <h2>Business Consulting</h2>
                    <p>
                        Clear, evidence-led guidance to help you make better decisions, improve performance and
                        move your organisation forward with confidence.
                    </p>
                    <ul>
                        <li>Strategy and operational planning</li>
                        <li>Process improvement</li>
                        <li>Performance analysis</li>
                    </ul>
                </div>
            </article>

            <article class="service-card">
                <div class="service-number">02</div>
                <div class="service-content">
                    <h2>Corporate Development</h2>
                    <p>
                        Build stronger systems, teams and structures that support your long-term objectives
                        and adapt as your business evolves.
                    </p>
                    <ul>
                        <li>Organisational development</li>
                        <li>Leadership support</li>
                        <li>Change management</li>
                    </ul>
                </div>
            </article>

            <article class="service-card">
                <div class="service-number">03</div>
                <div class="service-content">
                    <h2>Project Management</h2>
                    <p>
                        Structured project delivery with clear responsibilities, reliable communication and
                        a sharp focus on time, quality and results.
                    </p>
                    <ul>
                        <li>Project planning and control</li>
                        <li>Risk and resource management</li>
                        <li>Delivery and reporting</li>
                    </ul>
                </div>
            </article>

            <article class="service-card">
                <div class="service-number">04</div>
                <div class="service-content">
                    <h2>Human Resources</h2>
                    <p>
                        Practical people solutions that help you recruit, develop and retain talent while
                        creating a productive workplace culture.
                    </p>
                    <ul>
                        <li>HR strategy and advisory</li>
                        <li>Recruitment support</li>
                        <li>Policy and compliance guidance</li>
                    </ul>
                </div>
            </article>
        </div>
    </section>

    <section class="services-process section-padding">
        <div class="container">
            <div class="services-process-heading">
                <p class="eyebrow"><span></span> Our approach</p>
                <h2>From understanding to impact</h2>
            </div>

            <div class="process-grid">
                <div class="process-step">
                    <span>1</span>
                    <h3>Discover</h3>
                    <p>We listen, assess your needs and define the real challenge.</p>
                </div>
                <div class="process-step">
                    <span>2</span>
                    <h3>Plan</h3>
                    <p>We create a clear, practical roadmap with measurable goals.</p>
                </div>
                <div class="process-step">
                    <span>3</span>
                    <h3>Deliver</h3>
                    <p>We work alongside your team to turn plans into meaningful action.</p>
                </div>
                <div class="process-step">
                    <span>4</span>
                    <h3>Improve</h3>
                    <p>We measure outcomes and help embed lasting improvements.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <p>Ready to move forward?</p>
                <h2>Let us help you find the next step.</h2>
            </div>
            <?php
            $contact_url = function_exists('home_url') ? home_url('/contact/') : '/contact/';
            ?>
            <a class="button button-light" href="<?php echo esc_url($contact_url); ?>">Start a conversation <span>&rarr;</span></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>