<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'Our Process | BASSIPROG DIGITAL SOLUTIONS',
        'description' => 'See how BASSIPROG discovers, plans, designs, develops, tests, and supports digital solutions.',
    ])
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
          <a href="/">Home</a><a href="/about">About Us</a>
          <div class="nav-dropdown">
            <a href="/services" class="nav-dropdown-link">Services</a>
            <div class="nav-dropdown-menu">
              @foreach (config('digital_services') as $slug => $service)
                <a href="{{ route('services.show', ['service' => $slug]) }}">{{ $service['title'] }}</a>
              @endforeach
            </div>
          </div>
          <a href="/process" class="active">Our Process</a><a href="/portfolio">Projects</a>
          <a href="/insights">Insights</a><a href="/contact">Contact Us</a>
        </nav>
        @include('partials.theme-toggle')
        <a class="button button-primary nav-cta" href="/contact">Let’s Talk</a>
        <button class="mobile-toggle" type="button" aria-label="Open menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>
      <div class="mobile-panel">
        <a href="/">Home</a><a href="/about">About Us</a><a href="/services">Services</a>
        <div class="mobile-service-links">
          @foreach (config('digital_services') as $slug => $service)
            <a href="{{ route('services.show', ['service' => $slug]) }}">{{ $service['title'] }}</a>
          @endforeach
        </div>
        <a href="/process">Our Process</a><a href="/portfolio">Projects</a>
        <a href="/insights">Insights</a><a href="/contact">Contact Us</a>
      </div>
    </header>

    <main>
      <section class="page-hero">
        <div class="container page-hero-grid reveal">
          <div class="page-hero-copy">
            <p class="eyebrow eyebrow-dark">Our process</p>
            <h1>A clear path from business challenge to digital solution.</h1>
            <p>We work in practical stages, keeping requirements, decisions, and delivery visible throughout the project.</p>
          </div>
          <figure class="page-hero-image">
            <img
              src="{{ asset('assets/images/workflow-automation.webp') }}"
              alt="Illustrative workflow diagram showing connected steps and approvals"
              width="500"
              height="380"
              fetchpriority="high"
            />
            <figcaption>Illustrative workflow example.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section">
        <div class="container process-grid">
          <article class="process-step process-stage reveal">
            <img class="process-visual" src="{{ asset('assets/images/process/discovery.svg') }}" alt="" width="96" height="96" loading="lazy" />
            <span>01</span><h2>Discover</h2>
            <p>Understand your business, users, workflows, constraints, and desired outcomes before settling on a solution.</p>
          </article>
          <article class="process-step process-stage reveal">
            <img class="process-visual" src="{{ asset('assets/images/process/strategy.svg') }}" alt="" width="96" height="96" loading="lazy" />
            <span>02</span><h2>Strategise</h2>
            <p>Define priorities, scope, technical options, risks, and a delivery plan suited to your organisation.</p>
          </article>
          <article class="process-step process-stage reveal">
            <img class="process-visual" src="{{ asset('assets/images/process/design.svg') }}" alt="" width="96" height="96" loading="lazy" />
            <span>03</span><h2>Design</h2>
            <p>Shape information, interactions, and interfaces so the product is understandable and usable.</p>
          </article>
          <article class="process-step process-stage reveal">
            <img class="process-visual" src="{{ asset('assets/images/process/development.svg') }}" alt="" width="96" height="96" loading="lazy" />
            <span>04</span><h2>Develop</h2>
            <p>Build the agreed solution in focused increments, keeping implementation maintainable and testable.</p>
          </article>
          <article class="process-step process-stage reveal">
            <img class="process-visual" src="{{ asset('assets/images/process/testing.svg') }}" alt="" width="96" height="96" loading="lazy" />
            <span>05</span><h2>Test</h2>
            <p>Check expected workflows, accessibility, performance, and security considerations before release.</p>
          </article>
          <article class="process-step process-stage reveal">
            <img class="process-visual" src="{{ asset('assets/images/process/deployment.svg') }}" alt="" width="96" height="96" loading="lazy" />
            <span>06</span><h2>Deploy</h2>
            <p>Prepare the application and infrastructure for a reliable launch.</p>
          </article>
          <article class="process-step process-stage reveal">
            <img class="process-visual" src="{{ asset('assets/images/process/support.svg') }}" alt="" width="96" height="96" loading="lazy" />
            <span>07</span><h2>Support</h2>
            <p>Maintain, improve, and respond to changing needs after launch.</p>
          </article>
        </div>
      </section>

      <section class="section cta-banner">
        <div class="container cta-box reveal">
          <div><p class="eyebrow eyebrow-dark">Start with discovery</p><h2>Let’s find the right next step for your project.</h2></div>
          <a class="button button-primary" href="/contact">Discuss Your Project</a>
        </div>
      </section>
    </main>

    @include('partials.footer')
    <script src="{{ asset('assets/script.js') }}"></script>
    @include('partials.contact-actions')
  </body>
</html>
