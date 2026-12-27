<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => $service['title'].' | BASSIPROG DIGITAL SOLUTIONS',
        'description' => $service['description'],
        'structuredData' => $structuredData,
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
            <a href="/services" class="nav-dropdown-link active">Services</a>
            <div class="nav-dropdown-menu">
              @foreach (config('digital_services') as $slug => $serviceLink)
                <a href="{{ route('services.show', ['service' => $slug]) }}">{{ $serviceLink['title'] }}</a>
              @endforeach
            </div>
          </div>
          <a href="/process">Our Process</a><a href="/portfolio">Projects</a><a href="/insights">Insights</a><a href="/contact">Contact Us</a>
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
          @foreach (config('digital_services') as $slug => $serviceLink)
            <a href="{{ route('services.show', ['service' => $slug]) }}">{{ $serviceLink['title'] }}</a>
          @endforeach
        </div>
        <a href="/process">Our Process</a><a href="/portfolio">Projects</a><a href="/insights">Insights</a><a href="/contact">Contact Us</a>
      </div>
    </header>

    <main>
      <section class="page-hero">
        <div class="container service-hero-grid reveal">
          <div class="page-hero-copy">
            <p class="eyebrow eyebrow-dark">{{ $service['eyebrow'] }}</p>
            <h1>{{ $service['title'] }}</h1>
            <p>{{ $service['intro'] }}</p>
            <a class="button button-primary" href="/contact">Discuss this service</a>
          </div>
          <figure class="page-hero-image service-hero-image">
            <img
              src="{{ asset('assets/images/'.$service['visual']) }}"
              alt="{{ $service['visual_alt'] }}"
              width="640"
              height="420"
              fetchpriority="high"
            />
            <figcaption>Original BASSIPROG service illustration.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Challenges we address</p>
            <h2>Start with the problems your team needs to solve.</h2>
          </div>
          <div class="info-grid">
            @foreach ($service['problems'] as $problem)
              <article class="info-card reveal"><p>{{ $problem }}</p></article>
            @endforeach
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container split-layout">
          <div class="reveal">
            <p class="eyebrow eyebrow-dark">Our solution</p>
            <h2>Practical delivery, shaped around your goals.</h2>
            @foreach ($service['solutions'] as $solution)
              <p>{{ $solution }}</p>
            @endforeach
          </div>
          <div class="info-card reveal">
            <h2>Capabilities</h2>
            <ul>
              @foreach ($service['capabilities'] as $capability)
                <li>{{ $capability }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">A clear delivery approach</p>
            <h2>From discovery to ongoing improvement.</h2>
          </div>
          <div class="service-approach-layout">
            <div class="process-grid">
              @foreach ($service['approach'] as $index => $step)
                <article class="process-step reveal">
                  <span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                  <h3>{{ $step }}</h3>
                </article>
              @endforeach
            </div>
            <figure class="service-support-image reveal">
              <img
                src="{{ asset('assets/images/'.$service['support_visual']) }}"
                alt="{{ $service['support_visual_alt'] }}"
                width="{{ $service['support_visual_width'] }}"
                height="{{ $service['support_visual_height'] }}"
                loading="lazy"
              />
              <figcaption>Illustrative visual; not a client case study.</figcaption>
            </figure>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Common use cases</p>
            <h2>Adaptable to different industries and teams.</h2>
            <p>These are potential use cases, not a claim of completed client work.</p>
          </div>
          <div class="industry-grid">
            @foreach ($service['industries'] as $industry)
              <div class="industry-item reveal">{{ $industry }}</div>
            @endforeach
          </div>
        </div>
      </section>

      <section class="section section-alt">
        <div class="container">
          <div class="section-heading reveal">
            <p class="eyebrow eyebrow-dark">Frequently asked questions</p>
            <h2>What to know before getting started.</h2>
          </div>
          <div class="faq-list">
            @foreach ($service['faqs'] as $faq)
              <details class="faq-item reveal">
                <summary>{{ $faq['question'] }}</summary>
                <p>{{ $faq['answer'] }}</p>
              </details>
            @endforeach
          </div>
        </div>
      </section>

      <section class="section cta-banner">
        <div class="container cta-box reveal">
          <div>
            <p class="eyebrow eyebrow-dark">Related work</p>
            <h2>Explore verified project case studies as they are published.</h2>
            <p>We only publish completed work after the details are confirmed and approved.</p>
          </div>
          <a class="button button-primary" href="/contact">Discuss Your Project</a>
        </div>
      </section>
    </main>

    @include('partials.footer')
    <script src="{{ asset('assets/script.js') }}"></script>
    @include('partials.contact-actions')
  </body>
</html>
