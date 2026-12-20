<?php get_header(); ?>
<main>
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow"><span></span> Independent corporate advisors</p>
                <h1>Welocome to your.<br><em>trusted professional business advisory.</em></h1>
                <p class="hero-lead">We help ambitious organizations turn complex decisions into focused strategies and measurable progress.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#contact">Start a conversation <span aria-hidden="true">&rarr;</span></a>
                    <a class="text-link" href="#services">Explore services <span aria-hidden="true">&darr;</span></a>
                </div>
            </div>

            <div class="hero-visual" aria-label="Corporate strategy visual">
                <div class="visual-grid"></div>
                <div class="orb orb-one"></div>
                <div class="orb orb-two"></div>
                <div class="visual-card">
                    <span class="card-label"></span>
                    <strong>All 3 services in one place</strong>
                    <div class="metric-row">
                        <span>Business Registration</span><span>01</span>
                    </div>
                    <div class="metric-row">
                        <span>Tax Preparation Services</span><span>02</span>
                    </div>
                    <div class="metric-row">
                        <span>Digital Marketing Services</span><span>03</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="proof-strip" aria-label="Business highlights">
        <div class="container proof-grid">
            <p>Trusted guidance for decisive leaders</p>
            <div><strong>15+</strong><span>Years of experience</span></div>
            <div><strong>120</strong><span>Projects delivered</span></div>
            <div><strong>98%</strong><span>Client satisfaction</span></div>
        </div>
    </section>

    <section class="services section" id="services">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow"><span></span> OUR BUSINESS REGISTRATION SERVICES</p>
                <h2>Company Registration made<br>simple, secure and professional.</h2>
            </div>
            <div class="services-grid">
                <article class="service-card">
                    <span class="service-number">01</span>
                    <div class="service-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><path d="M7 35V23M17 35V17M27 35V27M37 35V10M5 40h38"/></svg>
                    </div>
                    <h3>Company Name Reservation</h3>
                    <p>Choose and reserve your preferred company name with professional guidance and a smooth approval process.</p>
                    <a href="#contact" aria-label="Learn about business strategy">Learn more <span>&rarr;</span></a>
                </article>
                <article class="service-card featured">
                    <span class="service-number">02</span>
                    <div class="service-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="17"/><path d="M24 7v34M7 24h34M12 12l24 24M36 12 12 36"/></svg>
                    </div>
                    <h3>Company Incorporation</h3>
                    <p>Complete company registration with properly prepared documents, including Forms 01, 18, 19 and Articles of Association.</p>
                    <a href="#contact" aria-label="Learn about corporate advisory">Learn more <span>&rarr;</span></a>
                </article>
                <article class="service-card">
                    <span class="service-number">03</span>
                    <div class="service-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><path d="M8 40V21l16-11 16 11v19M17 40V27h14v13M5 40h38"/></svg>
                    </div>
                    <h3>Corporate Compliance & Documentation</h3>
                    <p>Get support with post-registration notices, company seals and essential documentation to establish your business in Sri Lanka.</p>
                    <a href="#contact" aria-label="Learn about operational excellence">Learn more <span>&rarr;</span></a>
                </article>
            </div>
        </div>
    </section>

    <section class="about section" id="tax">
        <div class="container about-grid">
            <div class="about-visual">
                <div class="about-panel">
                    <img class="home-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/home-page-image.jpg' ); ?>" alt="human hands working together on a project" />
                </div>
                <div class="experience-badge"><strong>15+</strong><span>Years of<br>experience</span></div>
            </div>
            <div class="about-copy" >
                <p class="eyebrow"><span></span> OUR TAX PREPARATION SERVICES</p>
                <h2>TAX PREP.<br><em>SERVICES.</em></h2>
                <p>Get expert guidance for your tax preparation and business needs.</p>
                <ul>
                    <li><span>&check;</span> Budget Analyst</li>
                    <li><span>&check;</span> Payroll Services</li>
                    <li><span>&check;</span> Financial Reports</li>
                    <li><span>&check;</span> Tax Planning</li>
                </ul>
                <a class="text-link dark" href="#contact">Call Today <span>&rarr;</span></a>
            </div>
        </div>
    </section>

    <section class="approach section" id="digital-marketing">
        <div class="container">
            <div class="section-heading centered">
                <p class="eyebrow"><span></span> Our DIGITAL MARKETING SERVICES</p>
                <h2>DIGITAL MARKETING AGENCY.</h2>
            </div>
            <div class="steps-grid">
                <article><span>01</span><h3>Discover</h3><p>We understand your business, identify your digital needs and determine the right website solution to support your goals.</p></article>
                <article><span>02</span><h3>Create</h3><p>We design and develop a unique, responsive website with essential features, including hosting, business email, SSL, payment gateway and social media integration.</p></article>
                <article><span>03</span><h3>Support</h3><p>We provide ongoing maintenance, free updates, technical assistance and after-sales support to keep your website running smoothly and your business growing.</p></article>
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