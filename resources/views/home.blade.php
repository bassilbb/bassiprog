<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'BASSIPROG DIGITAL SOLUTIONS | Software Engineering & Automation',
        'description' => 'BASSIPROG DIGITAL SOLUTIONS helps businesses modernise operations with software engineering, UX design, and intelligent business automation.',
        'structuredData' => [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'BASSIPROG DIGITAL SOLUTIONS',
            'url' => url('/'),
            'description' => 'Software engineering, digital product development, business automation, and technology consulting.',
        ],
    ])
    <meta
      name="keywords"
      content="software development company, web design company, web application development, mobile app development, UI/UX design services, business process automation, workflow automation, digital transformation consulting"
    />
    <meta name="theme-color" content="#071426" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}" />
  </head>
  <body>
    <header class="site-header">
      <div class="container nav-wrap">
        @include('partials.brand', ['class' => 'brand'])

        <nav class="main-nav" aria-label="Main navigation">
          <a href="/" class="active">Home</a>
          <a href="/about">About Us</a>
          <div class="nav-dropdown">
            <a href="/services" class="nav-dropdown-link">Services</a>
            <div class="nav-dropdown-menu">
              @foreach (config('digital_services') as $slug => $service)
                <a href="{{ route('services.show', ['service' => $slug]) }}">{{ $service['title'] }}</a>
              @endforeach
            </div>
          </div>
          <a href="/process">Our Process</a>
          <a href="/portfolio">Projects</a>
          <a href="/insights">Insights</a>
          <a href="/contact">Contact Us</a>
        </nav>

        @include('partials.theme-toggle')
        <a class="button button-primary nav-cta" href="/contact">Let’s Talk</a>

        <button class="mobile-toggle" type="button" aria-label="Open menu" aria-expanded="false">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
      <div class="mobile-panel">
        <a href="/">Home</a>
        <a href="/about">About Us</a>
        <a href="/services">Services</a>
        <div class="mobile-service-links">
          @foreach (config('digital_services') as $slug => $service)
            <a href="{{ route('services.show', ['service' => $slug]) }}">{{ $service['title'] }}</a>
          @endforeach
        </div>
        <a href="/process">Our Process</a>
        <a href="/portfolio">Projects</a>
        <a href="/insights">Insights</a>
        <a href="/contact">Contact Us</a>
      </div>
    </header>

    <main>
      <section class="hero">
        <div class="container hero-grid">
          <div class="hero-copy reveal">
            <p class="eyebrow">Software Engineering • Automation • Digital Innovation</p>
            <h1>We Build Digital Solutions That Make Businesses Work Smarter.</h1>
            <p class="lede">
              From custom software and web applications to intelligent business automation, we help
              organisations turn complexity into elegant digital experiences and efficient operations.
            </p>
            <div class="hero-actions">
              <a class="button button-primary" href="/contact">Start a Project</a>
              <a class="button button-secondary" href="/services">Explore Our Services</a>
            </div>
            <div class="hero-trust" aria-label="Core services">
              <span>Software Development</span>
              <span>Web &amp; Mobile Apps</span>
              <span>Business Automation</span>
              <span>Technology Consulting</span>
            </div>
          </div>

          <div class="hero-visual reveal">
            <figure class="hero-art">
              <img
                src="{{ asset('assets/images/dashboard-concept.webp') }}"
                alt="Illustrative desktop and mobile dashboard concept, not a BASSIPROG client project"
                width="1152"
                height="768"
                fetchpriority="high"
              />
              <figcaption>Illustrative interface concept—not a client project.</figcaption>
            </figure>
          </div>
        </div>
      </section>

      <section class="partners trust-bar">
        <div class="container trust-strip reveal">
          <p>Your Technology Partner for What’s Next.</p>
          <div class="trust-items">
            <span>Custom Software Engineering</span>
            <span>Digital Product Innovation</span>
            <span>Intelligent Business Automation</span>
            <span>Strategic Technology Consulting</span>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container about-preview split-layout reveal">
          <div>
            <p class="eyebrow eyebrow-dark">About BASSIPROG</p>
            <h2>Engineering technology around the way businesses work.</h2>
            <p>
              We design, build, and automate practical digital systems that help organisations modernise
              operations and create clearer experiences for their teams and customers.
            </p>
            <a class="button button-secondary" href="/about">Get to know us</a>
          </div>
          <figure class="editorial-image">
            <img
              src="{{ asset('assets/images/software-team.webp') }}"
              alt="Illustrative image of a software engineer working in a technology workspace"
              width="1152"
              height="768"
              loading="lazy"
            />
            <figcaption>Illustrative technology workspace imagery.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Technology solutions</p>
            <h2>Technology Solutions Built Around Your Business.</h2>
          </div>

          <div class="services-grid">
            <article class="service-card reveal">
              <img class="service-card-image" src="{{ asset('assets/images/services/software-development.svg') }}" alt="" width="640" height="420" loading="lazy" />
              <div class="service-icon">01</div>
              <h3>Software Development</h3>
              <p>Custom business systems, ERP, CRM, and operational software tailored to real business needs.</p>
              <ul>
                <li>Enterprise systems</li>
                <li>Database architecture</li>
                <li>Integrations</li>
              </ul>
              <a href="{{ route('services.show', ['service' => 'software-development']) }}">Explore Service</a>
            </article>

            <article class="service-card reveal">
              <img class="service-card-image" src="{{ asset('assets/images/services/web-design-development.svg') }}" alt="" width="640" height="420" loading="lazy" />
              <div class="service-icon">02</div>
              <h3>Web Design &amp; Development</h3>
              <p>High-converting websites and digital platforms designed to build trust and drive growth.</p>
              <ul>
                <li>Corporate websites</li>
                <li>CMS design</li>
                <li>Responsive UX</li>
              </ul>
              <a href="{{ route('services.show', ['service' => 'web-design-development']) }}">Explore Service</a>
            </article>

            <article class="service-card reveal">
              <img class="service-card-image" src="{{ asset('assets/images/services/mobile-web-applications.svg') }}" alt="" width="640" height="420" loading="lazy" />
              <div class="service-icon">03</div>
              <h3>Mobile &amp; Web Apps</h3>
              <p>Customer-facing experiences and internal tools that scale with your business goals.</p>
              <ul>
                <li>PWA and SaaS</li>
                <li>Android/iOS</li>
                <li>Cross-platform apps</li>
              </ul>
              <a href="{{ route('services.show', ['service' => 'mobile-web-applications']) }}">Explore Service</a>
            </article>

            <article class="service-card reveal">
              <img class="service-card-image" src="{{ asset('assets/images/services/ui-ux-product-design.svg') }}" alt="" width="640" height="420" loading="lazy" />
              <div class="service-icon">04</div>
              <h3>UI/UX &amp; Product Design</h3>
              <p>Clearer journeys, better decisions, and product experiences that users actually love.</p>
              <ul>
                <li>Research and strategy</li>
                <li>Wireframes</li>
                <li>Design systems</li>
              </ul>
              <a href="{{ route('services.show', ['service' => 'ui-ux-product-design']) }}">Explore Service</a>
            </article>

            <article class="service-card featured reveal">
              <img class="service-card-image" src="{{ asset('assets/images/services/business-process-automation.svg') }}" alt="" width="640" height="420" loading="lazy" />
              <div class="service-icon">05</div>
              <h3>Business Process Automation</h3>
              <p>Replace repetitive manual work with smarter workflows, connected systems, and reliable automation.</p>
              <ul>
                <li>Workflow automation</li>
                <li>Data processing</li>
                <li>Approval systems</li>
              </ul>
              <a href="{{ route('services.show', ['service' => 'business-process-automation']) }}">Explore Service</a>
            </article>

            <article class="service-card reveal">
              <img class="service-card-image" src="{{ asset('assets/images/services/technology-consulting.svg') }}" alt="" width="640" height="420" loading="lazy" />
              <div class="service-icon">06</div>
              <h3>Technology Consulting</h3>
              <p>Practical digital strategy and technical guidance to help you choose the right path forward.</p>
              <ul>
                <li>Architecture reviews</li>
                <li>Digital strategy</li>
                <li>System integration</li>
              </ul>
              <a href="{{ route('services.show', ['service' => 'technology-consulting']) }}">Explore Service</a>
            </article>
          </div>
        </div>
      </section>

      <section class="automation-highlight section section-alt">
        <div class="container automation-grid">
          <div class="automation-copy reveal">
            <p class="eyebrow eyebrow-dark">Business automation</p>
            <h2>Less Manual Work. More Intelligent Business Operations.</h2>
            <p>
              We help businesses eliminate repetitive processes by designing and implementing intelligent
              automation systems that connect tools, simplify work, reduce bottlenecks, and improve output.
            </p>
            <a class="button button-primary" href="/contact">Automate Your Business</a>
          </div>
          <figure class="workflow-figure reveal">
            <img
              src="{{ asset('assets/images/workflow-automation.webp') }}"
              alt="Workflow diagram showing connected inputs, automated steps, validation, approval, and improved outcomes"
              width="500"
              height="380"
              loading="lazy"
            />
            <figcaption>Example of how connected steps can make routine work more visible.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Why choose us</p>
            <h2>Why Businesses Choose BASSIPROG.</h2>
          </div>
          <div class="features-grid">
            <div class="feature-item reveal">
              <span>01</span>
              <h3>Business-focused solutions</h3>
            </div>
            <div class="feature-item reveal">
              <span>02</span>
              <h3>Custom-built applications</h3>
            </div>
            <div class="feature-item reveal">
              <span>03</span>
              <h3>Scalable architecture</h3>
            </div>
            <div class="feature-item reveal">
              <span>04</span>
              <h3>User-centred design</h3>
            </div>
            <div class="feature-item reveal">
              <span>05</span>
              <h3>Automation-first thinking</h3>
            </div>
            <div class="feature-item reveal">
              <span>06</span>
              <h3>Reliable technical partnership</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="section process-section section-alt">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Our process</p>
            <h2>From Insight to Impact.</h2>
          </div>
          <div class="process-grid">
            <article class="process-step reveal">
              <img class="process-visual" src="{{ asset('assets/images/process/discovery.svg') }}" alt="" width="96" height="96" loading="lazy" />
              <span>01</span>
              <h3>Discover</h3>
              <p>Understand business needs, pains, and opportunities.</p>
            </article>
            <article class="process-step reveal">
              <img class="process-visual" src="{{ asset('assets/images/process/strategy.svg') }}" alt="" width="96" height="96" loading="lazy" />
              <span>02</span>
              <h3>Strategise</h3>
              <p>Define the right technology approach and roadmap.</p>
            </article>
            <article class="process-step reveal">
              <img class="process-visual" src="{{ asset('assets/images/process/design.svg') }}" alt="" width="96" height="96" loading="lazy" />
              <span>03</span>
              <h3>Design</h3>
              <p>Create intuitive interfaces and streamlined journeys.</p>
            </article>
            <article class="process-step reveal">
              <img class="process-visual" src="{{ asset('assets/images/process/development.svg') }}" alt="" width="96" height="96" loading="lazy" />
              <span>04</span>
              <h3>Develop</h3>
              <p>Engineer robust, standards-based digital solutions.</p>
            </article>
            <article class="process-step reveal">
              <img class="process-visual" src="{{ asset('assets/images/process/testing.svg') }}" alt="" width="96" height="96" loading="lazy" />
              <span>05</span>
              <h3>Test</h3>
              <p>Validate quality, performance, and security.</p>
            </article>
            <article class="process-step reveal">
              <img class="process-visual" src="{{ asset('assets/images/process/deployment.svg') }}" alt="" width="96" height="96" loading="lazy" />
              <span>06</span>
              <h3>Deploy</h3>
              <p>Prepare for a reliable launch.</p>
            </article>
            <article class="process-step reveal">
              <img class="process-visual" src="{{ asset('assets/images/process/support.svg') }}" alt="" width="96" height="96" loading="lazy" />
              <span>07</span>
              <h3>Support</h3>
              <p>Maintain and improve the solution over time.</p>
            </article>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Portfolio</p>
            <h2>Digital Products That Solve Real Business Problems.</h2>
          </div>
          <div class="project-placeholder project-placeholder-grid reveal">
            <div>
              <p>Browse illustrative sample concepts for our service categories. They are placeholders, not real client work, and can be replaced with approved case studies later.</p>
              <a href="{{ route('portfolio') }}">Browse sample concepts</a>
            </div>
            <figure class="concept-image">
              <img
                src="{{ asset('assets/images/services/software-development.svg') }}"
                alt="Illustrative software interface concept, not a published BASSIPROG project"
                width="640"
                height="420"
                loading="lazy"
              />
              <figcaption>Concept artwork only; no client work is shown here.</figcaption>
            </figure>
          </div>
        </div>
      </section>

      <section class="section cta-banner home-build-cta">
        <div class="container cta-box reveal">
          <div>
            <p class="eyebrow eyebrow-dark">Let’s build</p>
            <h2>Have an Idea? Let’s Build Something Exceptional.</h2>
          </div>
          <a class="button button-primary home-build-cta-button" href="/contact">Discuss Your Project</a>
        </div>
      </section>

      <section class="section newsletter-section">
        <div class="container newsletter-box reveal">
          <div>
            <p class="eyebrow eyebrow-dark">Digital insights</p>
            <h2>Get practical technology and automation insights.</h2>
          </div>
          <form method="POST" action="{{ route('newsletter.store') }}" class="newsletter-form">
            @csrf
            <input type="text" name="newsletter_hp" class="visually-hidden" tabindex="-1" autocomplete="off" aria-hidden="true" />
            <label class="visually-hidden" for="newsletter-email">Email address</label>
            <input id="newsletter-email" type="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" maxlength="255" required />
            <button type="submit" class="button button-primary">Subscribe</button>
          </form>
          @if (session('newsletter_success'))
            <p class="form-status" role="status">{{ session('newsletter_success') }}</p>
          @endif
          @error('email')
            <p class="field-error" role="alert">{{ $message }}</p>
          @enderror
        </div>
      </section>
    </main>

    {{-- <footer class="site-footer">
      <div class="container footer-grid">
        <div>
          @include('partials.brand', ['class' => 'brand footer-brand'])
          <p>
            We design, build, and automate digital solutions that help businesses operate better and grow faster.
          </p>
        </div>

        <div>
          <h3>Quick Links</h3>
          <ul>
            <li><a href="/about">About Us</a></li>
            <li><a href="/services">Services</a></li>
            <li><a href="/process">Our Process</a></li>
            <li><a href="/portfolio">Projects</a></li>
            <li><a href="/insights">Insights</a></li>
            <li><a href="/contact">Contact</a></li>
          </ul>
        </div>

        <div>
          <h3>Services</h3>
          <ul>
            <li><a href="{{ route('services.show', ['service' => 'software-development']) }}">Software Development</a></li>
            <li><a href="{{ route('services.show', ['service' => 'web-design-development']) }}">Web Design</a></li>
            <li><a href="{{ route('services.show', ['service' => 'mobile-web-applications']) }}">Mobile &amp; Web Apps</a></li>
            <li><a href="{{ route('services.show', ['service' => 'ui-ux-product-design']) }}">UI/UX Design</a></li>
            <li><a href="{{ route('services.show', ['service' => 'business-process-automation']) }}">Automation</a></li>
            <li><a href="{{ route('services.show', ['service' => 'technology-consulting']) }}">Technology Consulting</a></li>
          </ul>
        </div>

        <div>
          <h3>Contact</h3>
          <ul>
            @if (config('company.email'))
              <li><a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a></li>
            @endif
            @if (config('company.phone'))
              <li><a href="tel:{{ preg_replace('/[^\d+]/', '', config('company.phone')) }}">{{ config('company.phone') }}</a></li>
            @endif
            @if (config('company.whatsapp'))
              <li><a href="https://wa.me/{{ preg_replace('/\D+/', '', config('company.whatsapp')) }}">WhatsApp</a></li>
            @endif
            @if (config('company.address'))
              <li><span>{{ config('company.address') }}</span></li>
            @endif
            <li><a href="/contact">Project enquiry form</a></li>
          </ul>
        </div>
      </div>
      <div class="container footer-bottom">
        <span>© {{ now()->year }} BASSIPROG DIGITAL SOLUTIONS</span>
        <div>
          <a href="/privacy-policy">Privacy Policy</a>
          <a href="/terms-of-service">Terms of Service</a>
        </div>
      </div>
    </footer> --}}
    @include('partials.footer')

    <script src="{{ asset('assets/script.js') }}"></script>
    @include('partials.contact-actions')
  </body>
</html>
