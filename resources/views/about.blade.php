<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'About BASSIPROG | Digital Solutions and Business Innovation',
        'description' => 'Learn about BASSIPROG DIGITAL SOLUTIONS, our mission, values, and approach to building practical digital systems for growing businesses.',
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
          <a href="/about" class="active">About Us</a>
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
      <section class="page-hero image-page-hero homepage-hero-background">
        <div class="container page-hero-grid reveal">
          <div class="page-hero-copy">
            <p class="eyebrow eyebrow-dark">About BASSIPROG</p>
            <h1>Engineering Technology. Empowering Business Growth.</h1>
            <p>
              We build practical, secure, and scalable digital systems that help businesses modernise,
              automate, and compete with confidence in a rapidly evolving market.
            </p>
          </div>
          <figure class="page-hero-image">
            <img
              src="{{ asset('assets/images/software-team.webp') }}"
              alt="Illustrative image of a software engineer working at a multi-screen workstation"
              width="1152"
              height="768"
              fetchpriority="high"
            />
            <figcaption>Illustrative technology workspace imagery.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section">
        <div class="container about-story-grid reveal">
          <div>
            <p class="eyebrow eyebrow-dark">Our story</p>
            <h2>We turn business challenges into digital opportunities.</h2>
            <p>
              BASSIPROG DIGITAL SOLUTIONS helps organisations move beyond manual work, disconnected tools,
              and outdated systems. The focus is practical technology that can improve productivity and
              simplify operations.
            </p>
            <p>
              We work with businesses that want dependable digital partners capable of delivering high-quality
              software, user experiences, and automation strategies from concept to launch and beyond.
            </p>
            <a class="button button-secondary" href="/services">Explore what we do</a>
          </div>
          <figure class="editorial-image concept-image">
            <img
              src="{{ asset('assets/images/dashboard-concept.webp') }}"
              alt="Illustrative desktop and mobile software dashboard concept"
              width="1152"
              height="768"
              loading="lazy"
            />
            <figcaption>Concept interface artwork—not a client project.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Mission & vision</p>
            <h2>Clear direction. Real impact.</h2>
          </div>
          <div class="info-grid">
            <article class="info-card reveal">
              <h3>Our Vision</h3>
              <p>
                To become a trusted technology partner for organisations seeking digital innovation,
                improved operations, and sustainable growth.
              </p>
            </article>
            <article class="info-card reveal">
              <h3>Our Mission</h3>
              <p>
                To design and build secure, scalable, and user-centred solutions that solve business
                problems and create long-term value.
              </p>
            </article>
            <article class="info-card reveal">
              <h3>Our Approach</h3>
              <p>
                We combine strategic thinking, modern engineering practices, and business-first design to
                deliver systems that are practical, maintainable, and built to scale.
              </p>
            </article>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Core values</p>
            <h2>What guides how we work.</h2>
          </div>
          <div class="values-grid">
            <div class="value-item reveal"><img src="{{ asset('assets/images/process/discovery.svg') }}" alt="" width="56" height="56" loading="lazy" /><span>Innovation</span></div>
            <div class="value-item reveal"><img src="{{ asset('assets/images/process/testing.svg') }}" alt="" width="56" height="56" loading="lazy" /><span>Excellence</span></div>
            <div class="value-item reveal"><img src="{{ asset('assets/images/process/strategy.svg') }}" alt="" width="56" height="56" loading="lazy" /><span>Integrity</span></div>
            <div class="value-item reveal"><img src="{{ asset('assets/images/process/support.svg') }}" alt="" width="56" height="56" loading="lazy" /><span>Collaboration</span></div>
            <div class="value-item reveal"><img src="{{ asset('assets/images/process/deployment.svg') }}" alt="" width="56" height="56" loading="lazy" /><span>Reliability</span></div>
            <div class="value-item reveal"><img src="{{ asset('assets/images/process/development.svg') }}" alt="" width="56" height="56" loading="lazy" /><span>Continuous Improvement</span></div>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Industries we serve</p>
            <h2>Technology shaped for different sectors.</h2>
            <p>Potential use cases include the sectors below; these are not claims of completed client work.</p>
          </div>
          <div class="industry-grid">
            <div class="industry-item reveal">Healthcare</div>
            <div class="industry-item reveal">Education</div>
            <div class="industry-item reveal">Finance</div>
            <div class="industry-item reveal">Retail</div>
            <div class="industry-item reveal">Logistics</div>
            <div class="industry-item reveal">Professional Services</div>
            <div class="industry-item reveal">Startups</div>
            <div class="industry-item reveal">SMEs</div>
          </div>
        </div>
      </section>

      <section class="section cta-banner">
        <div class="container cta-box reveal">
          <div>
            <p class="eyebrow eyebrow-dark">Let’s work together</p>
            <h2>Need a technology partner for your next digital initiative?</h2>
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
