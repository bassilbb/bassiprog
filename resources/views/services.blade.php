<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'BASSIPROG Services | Software, Design, Automation & Consulting',
        'description' => 'Discover BASSIPROG DIGITAL SOLUTIONS services including software development, web design, app development, UX design, automation, and consulting.',
    ])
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
          <a href="/">Home</a>
          <a href="/about">About Us</a>
          <div class="nav-dropdown">
            <a href="/services" class="nav-dropdown-link active">Services</a>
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
      <section class="page-hero">
        <div class="container page-hero-grid reveal">
          <div class="page-hero-copy">
            <p class="eyebrow eyebrow-dark">Our services</p>
            <h1>Software, design, automation, and strategy for modern business growth.</h1>
            <p>
              We help organisations build better systems, streamline operations, and create digital experiences that
              support long-term growth.
            </p>
          </div>
          <figure class="page-hero-image">
            <img
              src="{{ asset('assets/images/services/software-development.svg') }}"
              alt="Illustration of custom software systems for business operations"
              width="640"
              height="420"
              fetchpriority="high"
            />
            <figcaption>Illustrative software engineering artwork.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section">
        <div class="container service-page-grid">
          <article class="service-detail service-visual-card reveal">
            <img class="service-detail-image" src="{{ asset('assets/images/services/software-development.svg') }}" alt="" width="640" height="420" loading="lazy" />
            <div class="service-detail-head">
              <span class="service-number">01</span>
              <h2>Software Development</h2>
            </div>
            <p>
              We design and develop custom business software that improves operational efficiency, enables better
              decision-making, and scales with your organisation.
            </p>
            <ul>
              <li>Business management systems</li>
              <li>ERP and CRM platforms</li>
              <li>Inventory and workflow systems</li>
              <li>API development and integrations</li>
            </ul>
            <a href="{{ route('services.show', ['service' => 'software-development']) }}">Explore software development</a>
          </article>

          <article class="service-detail service-visual-card reveal">
            <img class="service-detail-image" src="{{ asset('assets/images/services/web-design-development.svg') }}" alt="" width="640" height="420" loading="lazy" />
            <div class="service-detail-head">
              <span class="service-number">02</span>
              <h2>Web Design &amp; Development</h2>
            </div>
            <p>
              We build professional digital experiences that communicate credibility, simplify access, and convert users
              into customers or leads.
            </p>
            <ul>
              <li>Corporate and institutional websites</li>
              <li>E-commerce and content platforms</li>
              <li>Landing pages and redesigns</li>
              <li>Website maintenance and support</li>
            </ul>
            <a href="{{ route('services.show', ['service' => 'web-design-development']) }}">Explore web design and development</a>
          </article>

          <article class="service-detail service-visual-card reveal">
            <img class="service-detail-image" src="{{ asset('assets/images/services/mobile-web-applications.svg') }}" alt="" width="640" height="420" loading="lazy" />
            <div class="service-detail-head">
              <span class="service-number">03</span>
              <h2>Mobile &amp; Web Applications</h2>
            </div>
            <p>
              From customer experiences to internal operations, we build web and mobile products designed for speed,
              flexibility, and business growth.
            </p>
            <ul>
              <li>Custom web apps</li>
              <li>Progressive web applications</li>
              <li>Android and iOS products</li>
              <li>SaaS platform development</li>
            </ul>
            <a href="{{ route('services.show', ['service' => 'mobile-web-applications']) }}">Explore mobile and web applications</a>
          </article>

          <article class="service-detail service-visual-card reveal">
            <img class="service-detail-image" src="{{ asset('assets/images/services/ui-ux-product-design.svg') }}" alt="" width="640" height="420" loading="lazy" />
            <div class="service-detail-head">
              <span class="service-number">04</span>
              <h2>UI/UX &amp; Product Design</h2>
            </div>
            <p>
              We craft clear, user-focused interfaces and digital experiences that reduce friction and make products easier to use.
            </p>
            <ul>
              <li>User research and discovery</li>
              <li>Wireframes and interactive prototypes</li>
              <li>Design systems and usability testing</li>
              <li>Accessibility-first interfaces</li>
            </ul>
            <a href="{{ route('services.show', ['service' => 'ui-ux-product-design']) }}">Explore UI/UX and product design</a>
          </article>

          <article class="service-detail service-visual-card reveal featured-service">
            <img class="service-detail-image" src="{{ asset('assets/images/services/business-process-automation.svg') }}" alt="" width="640" height="420" loading="lazy" />
            <div class="service-detail-head">
              <span class="service-number">05</span>
              <h2>Business Process Automation</h2>
            </div>
            <p>
              We help businesses remove repetitive, manual work by automating approvals, reporting, documentation,
              data handling, and operational processes.
            </p>
            <ul>
              <li>Workflow and approval automation</li>
              <li>Automated reporting and notifications</li>
              <li>Document and data processing</li>
              <li>System integrations and AI-assisted operations</li>
            </ul>
            <a href="{{ route('services.show', ['service' => 'business-process-automation']) }}">Explore business automation</a>
          </article>

          <article class="service-detail service-visual-card reveal">
            <img class="service-detail-image" src="{{ asset('assets/images/services/technology-consulting.svg') }}" alt="" width="640" height="420" loading="lazy" />
            <div class="service-detail-head">
              <span class="service-number">06</span>
              <h2>Technology Consulting</h2>
            </div>
            <p>
              We help teams define the right digital roadmap, architecture, and implementation strategy to support their business goals.
            </p>
            <ul>
              <li>Digital transformation strategy</li>
              <li>System integration consulting</li>
              <li>Architecture planning and reviews</li>
              <li>Technical project planning</li>
            </ul>
            <a href="{{ route('services.show', ['service' => 'technology-consulting']) }}">Explore technology consulting</a>
          </article>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">How we work</p>
            <h2>Simple, focused, and tailored to your business.</h2>
          </div>
          <div class="info-grid">
            <article class="info-card reveal">
              <h3>1. Discover</h3>
              <p>We learn about your challenges, goals, constraints, and the workflows that matter most.</p>
            </article>
            <article class="info-card reveal">
              <h3>2. Design</h3>
              <p>We turn needs into clear product and system requirements with the right technology fit.</p>
            </article>
            <article class="info-card reveal">
              <h3>3. Deliver</h3>
              <p>We build, test, iterate, and deploy solutions with a strong focus on quality and usability.</p>
            </article>
          </div>
        </div>
      </section>

      <section class="section cta-banner">
        <div class="container cta-box reveal">
          <div>
            <p class="eyebrow eyebrow-dark">Need a tailored solution?</p>
            <h2>Tell us where your business needs support most.</h2>
          </div>
          <a class="button button-primary" href="/contact">Discuss Your Project</a>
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
