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
                <video width="590" height="360" controls autoplay muted loop playsinline>
                    <source src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/about-video.mp4'); ?>" type="video/mp4">
                </video>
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
                <h2>Provide one-stop solutions.</h2>
                <p>We help organizations navigate growth, change and complex decisions through practical expertise in accounting, tax, IT, digital solutions and finance advisory.</p>
            </article>
            <article>
                <span class="purpose-number">02</span>
                <p class="eyebrow"><span></span> Our vision</p>
                <h2>Turn ambition into progress.</h2>
                <p>To be the trusted partner for startups, SMEs and corporations seeking end-to-end business solutions that create lasting value and confident growth.</p>
            </article>
        </div>
    </section>

    <section class="about-page-values section">
        <div class="container">
            <div class="section-heading centered">
                <p class="eyebrow"><span></span> Tax &amp; financial reporting</p>
                <h2>Get your business records in order.</h2>
            </div>
            <div class="about-page-values-grid">
                <article>
                </article>
                <article>
                    <span>01</span>
                    <h3>Accounting</h3>
                    <p>We prepare clear, accurate financial records.</p>
                </article>
                <article>
                    <span>02</span>
                    <h3>Tax advisory</h3>
                    <p>We help your business meet its obligations under Inland Revenue tax regulations.</p>
                </article>
                <article>
                    <span>03</span>
                    <h3>Dedicated support</h3>
                    <p>Dependable service committed to your business’s financial stability.</p>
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
