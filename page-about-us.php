<?php get_header(); ?>

<main>
    <section class="about-page-hero">
        <div class="container about-page-hero-grid">
            <div class="about-page-hero-copy">
                <p class="eyebrow"><span></span> About JAS Corporate</p>
                <h1>Purpose-led advice.<br><em>Practical results.</em></h1>
                <p>We help organizations make confident decisions, strengthen performance and move forward with clarity.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/')); ?>"><div class="about-page-hero-mark" aria-hidden="true">
                <span>JAS</span>
            </div></a>
        </div>
    </section>

    <section class="about-page-story section">
        <div class="container about-page-story-grid">
            <div class="about-page-visual">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/home-page-image.jpg'); ?>" alt="JAS Corporate team collaborating">
                <div class="experience-badge"><strong>15+</strong><span>Years of<br>experience</span></div>
            </div>
            <div class="about-page-copy">
                <p class="eyebrow"><span></span> Who we are</p>
                <h2>One-stop business solutions provider.<br><em>Shared ambition.</em></h2>
                <p>JAS Corporate is a one-stop business solutions provider, offering comprehensive services to help organizations navigate growth, change and complex decisions.</p>
                <p>Our approach helps businesses with accounting, tax, IT, digital solutions and finance advisory. JAS Corporate is a trusted consultancy firm offering end-to-end business solutions for startups, SMEs and corporations.</p>
            </div>
        </div>
    </section>

    <section class="about-page-purpose">
        <div class="container about-page-purpose-grid">
            <article>
                <span class="purpose-number">01</span>
                <p class="eyebrow"><span></span> Our mission</p>
                <h2>Make complexity clear.</h2>
                <p>We provide focused advice and hands-on support that helps organizations make better decisions and achieve sustainable growth.</p>
            </article>
            <article>
                <span class="purpose-number">02</span>
                <p class="eyebrow"><span></span> Our vision</p>
                <h2>Build stronger futures.</h2>
                <p>To be a trusted partner for ambitious organizations, known for integrity, insight and results that create lasting value.</p>
            </article>
        </div>
    </section>

    <section class="about-page-values section">
        <div class="container">
            <div class="section-heading centered">
                <p class="eyebrow"><span></span> What guides us</p>
                <h2>Our values.</h2>
            </div>
            <div class="about-page-values-grid">
                <article>
                    <span>01</span>
                    <h3>Integrity</h3>
                    <p>We act with honesty, discretion and a responsibility to do what is right.</p>
                </article>
                <article>
                    <span>02</span>
                    <h3>Clarity</h3>
                    <p>We communicate plainly and turn complex questions into useful direction.</p>
                </article>
                <article>
                    <span>03</span>
                    <h3>Partnership</h3>
                    <p>We work as an extension of your team, with shared ownership of outcomes.</p>
                </article>
                <article>
                    <span>04</span>
                    <h3>Progress</h3>
                    <p>We focus on decisions and actions that deliver meaningful, lasting results.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <p>Ready to move forward?</p>
                <h2>Let’s build what comes next.</h2>
            </div>
            <a class="button button-light" href="mailto:hello@jascorporate.com">Get in touch <span>&rarr;</span></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
