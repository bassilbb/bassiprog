<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => $project->title.' | BASSIPROG Case Study',
        'description' => $project->summary,
        'image' => $project->image_url,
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
            <a href="/services" class="nav-dropdown-link">Services</a>
            <div class="nav-dropdown-menu">
              @foreach (config('digital_services') as $slug => $service)
                <a href="{{ route('services.show', ['service' => $slug]) }}">{{ $service['title'] }}</a>
              @endforeach
            </div>
          </div>
          <a href="/process">Our Process</a><a href="/portfolio" class="active">Projects</a>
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
      <section class="page-hero image-page-hero case-study-hero">
        <div class="container case-study-hero-grid reveal">
          <div class="case-study-hero-copy">
            <p class="eyebrow eyebrow-dark">{{ $project->category }}</p>
            @if ($project->industry === 'Illustrative sample')
              <span class="portfolio-concept-label">Illustrative concept · not client work</span>
            @elseif ($project->industry)
              <p class="case-study-industry">{{ $project->industry }}</p>
            @endif
            <h1>{{ $project->title }}</h1>
            <p class="case-study-summary">{{ $project->summary }}</p>
            <div class="case-study-hero-meta">
              @if ($project->project_status)
                <span class="portfolio-status-badge">{{ $project->project_status }}</span>
              @endif
              @if ($project->is_featured)
                <span class="portfolio-featured-badge">Featured project</span>
              @endif
            </div>
            @if ($project->live_url)
              <a class="button button-primary" href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer">
                View live project <span aria-hidden="true">↗</span>
              </a>
            @endif
          </div>
          @if ($project->image_url)
            <figure class="case-study-hero-visual">
              <img
                src="{{ $project->image_url }}"
                alt="{{ $project->industry === 'Illustrative sample' ? $project->title.' illustrative concept artwork' : $project->title.' project preview' }}"
                width="960"
                height="600"
                fetchpriority="high"
              />
              @if ($project->industry === 'Illustrative sample')
                <figcaption>Original concept artwork created for this illustrative sample.</figcaption>
              @endif
            </figure>
          @endif
        </div>
      </section>
      @if ($project->gallery_images)
        <section class="section case-study-gallery-section" aria-label="Project gallery">
          <div class="container">
            <div class="case-study-gallery">
              @foreach ($project->gallery_images as $galleryImage)
                <figure>
                  <img
                    src="{{ asset('storage/'.$galleryImage) }}"
                    alt="{{ $project->title }} project gallery image {{ $loop->iteration }}"
                    loading="lazy"
                    decoding="async"
                  />
                </figure>
              @endforeach
            </div>
          </div>
        </section>
      @endif
      <section class="section">
        <div class="container case-study-content">
          <article class="info-card reveal">
            <h2>Business challenge</h2>
            <p class="case-study-copy">{{ $project->challenge }}</p>
          </article>
          <article class="info-card reveal">
            <h2>Proposed solution</h2>
            <p class="case-study-copy">{{ $project->solution }}</p>
          </article>
          <article class="info-card reveal">
            <h2>Development process</h2>
            <p class="case-study-copy">{{ $project->process }}</p>
          </article>
          <article class="info-card reveal">
            <h2>Technologies used</h2>
            <div class="technology-tags">
              @foreach ($technologies as $technology)
                <span>{{ $technology }}</span>
              @endforeach
            </div>
          </article>
          @if ($project->results)
            <article class="info-card reveal">
              <h2>Verified results</h2>
              <p class="case-study-copy">{{ $project->results }}</p>
            </article>
          @endif
        </div>
      </section>
      @if ($relatedProjects->isNotEmpty())
        <section class="section related-projects-section">
          <div class="container">
            <div class="section-heading">
              <p class="eyebrow">Explore more</p>
              <h2>More projects and concepts</h2>
            </div>
            <div class="portfolio-grid related-projects-grid">
              @foreach ($relatedProjects as $relatedProject)
                <article class="portfolio-item">
                  <div class="portfolio-image-wrap">
                    @if ($relatedProject->image_url)
                      <img
                        class="portfolio-thumb"
                        src="{{ $relatedProject->image_url }}"
                        alt="{{ $relatedProject->title }} project artwork"
                        loading="lazy"
                        decoding="async"
                      />
                    @else
                      <div class="portfolio-thumb portfolio-thumb-placeholder thumb-one" aria-hidden="true"></div>
                    @endif
                  </div>
                  <div class="portfolio-body">
                    <p class="project-meta">{{ $relatedProject->category }}</p>
                    <h3>{{ $relatedProject->title }}</h3>
                    <a class="portfolio-card-link" href="{{ route('portfolio.show', ['project' => $relatedProject->slug]) }}">
                      Explore project <span aria-hidden="true">→</span>
                    </a>
                  </div>
                </article>
              @endforeach
            </div>
          </div>
        </section>
      @endif
      <section class="section cta-banner">
        <div class="container cta-box reveal">
          <div><p class="eyebrow eyebrow-dark">Have a similar challenge?</p><h2>Let’s discuss a solution for your business.</h2></div>
          <a class="button button-primary" href="/contact">Discuss Your Project</a>
        </div>
      </section>
    </main>
    @include('partials.footer')
    <script src="{{ asset('assets/script.js') }}"></script>
    @include('partials.contact-actions')
  </body>
</html>
