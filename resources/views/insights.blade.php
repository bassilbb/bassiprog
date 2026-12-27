<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'Insights | BASSIPROG DIGITAL SOLUTIONS',
        'description' => 'Ideas and practical guidance on software engineering, digital product design, and business process automation.',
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
          <a href="/process">Our Process</a><a href="/portfolio">Projects</a>
          <a href="/insights" class="active">Insights</a><a href="/contact">Contact Us</a>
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
            <p class="eyebrow eyebrow-dark">Insights</p>
            <h1>Ideas for building better digital products and business workflows.</h1>
            <p>Practical articles on software, product design, and automation will be published here.</p>
          </div>
          <figure class="page-hero-image">
            <img
              src="{{ asset('assets/images/services/web-design-development.svg') }}"
              alt="Illustration of a responsive digital publishing and web design interface"
              width="640"
              height="420"
              fetchpriority="high"
            />
            <figcaption>Editorial illustration.</figcaption>
          </figure>
        </div>
      </section>
      <section class="section">
        <div class="container">
          <div class="project-placeholder insights-empty reveal">
            <div>
              <h2>Insights are being prepared.</h2>
              <p>No articles have been published yet. We’ll share original guidance here as it becomes available.</p>
            </div>
            <figure class="concept-image">
              <img
                src="{{ asset('assets/images/services/ui-ux-product-design.svg') }}"
                alt="Original illustration of a digital product design workspace"
                width="640"
                height="420"
                loading="lazy"
              />
              <figcaption>Editorial illustration; no article is being previewed.</figcaption>
            </figure>
          </div>
        </div>
      </section>
    </main>

    @include('partials.footer')
    <script src="{{ asset('assets/script.js') }}"></script>
    @include('partials.contact-actions')
  </body>
</html>
