<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'BASSIPROG Portfolio | Case Studies and Digital Products',
        'description' => 'Explore verified BASSIPROG DIGITAL SOLUTIONS case studies across software, web development, mobile apps, interface design, and automation.',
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
            <a href="/services" class="nav-dropdown-link">Services</a>
            <div class="nav-dropdown-menu">
              @foreach (config('digital_services') as $slug => $service)
                <a href="{{ route('services.show', ['service' => $slug]) }}">{{ $service['title'] }}</a>
              @endforeach
            </div>
          </div>
          <a href="/process">Our Process</a>
          <a href="/portfolio" class="active">Projects</a>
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
            <p class="eyebrow eyebrow-dark">Portfolio</p>
            <h1>Digital products and systems that make work clearer, faster, and smarter.</h1>
          </div>
          <figure class="page-hero-image">
            <img
              src="{{ asset('assets/images/dashboard-concept.webp') }}"
              alt="Illustrative dashboard concept; not a published BASSIPROG client project"
              width="1152"
              height="768"
              fetchpriority="high"
            />
            <figcaption>Illustrative interface concept—not a client project.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <nav
            class="filter-bar reveal"
            aria-label="Filter portfolio by category"
            data-portfolio-filters
            data-selected-category="{{ $selectedCategory ?? '*' }}"
          >
            <a
              class="filter-btn {{ $selectedCategory === null ? 'active' : '' }}"
              href="{{ route('portfolio') }}"
              data-portfolio-link
              @if ($selectedCategory === null) aria-current="page" @endif
            >All projects</a>
            @foreach ($categories as $category)
              <a
                class="filter-btn {{ $selectedCategory === $category ? 'active' : '' }}"
                href="{{ route('portfolio', ['category' => $category]) }}"
                data-portfolio-link
                @if ($selectedCategory === $category) aria-current="page" @endif
              >{{ $category }}</a>
            @endforeach
          </nav>

          <h2 class="portfolio-results-heading" id="portfolio-results-heading" tabindex="-1">
            {{ $selectedCategory ? $selectedCategory.' projects' : 'Portfolio projects' }}
          </h2>
          <p class="visually-hidden" data-portfolio-status role="status" aria-live="polite">
            Showing {{ $projects->count() }} of {{ $projects->total() }} projects.
          </p>
          <div class="portfolio-grid" data-portfolio-grid>
            @forelse ($projects as $project)
              <article class="portfolio-item reveal" data-category="{{ $project->category }}">
                <div class="portfolio-image-wrap">
                  @if ($project->image_url)
                  <img
                    class="portfolio-thumb"
                    src="{{ $project->image_url }}"
                    alt="{{ $project->industry === 'Illustrative sample' ? $project->title.' illustrative concept artwork' : $project->title.' project preview' }}"
                    loading="lazy"
                    decoding="async"
                  />
                  @else
                    <div class="portfolio-thumb portfolio-thumb-placeholder thumb-one" aria-hidden="true">
                      <span>{{ $project->category }}</span>
                    </div>
                  @endif
                  @if ($project->is_featured)
                    <span class="portfolio-featured-badge">Featured</span>
                  @endif
                </div>
                <div class="portfolio-body">
                  <div class="portfolio-card-meta">
                    <p class="project-meta">{{ $project->category }}</p>
                    @if ($project->project_status)
                      <span class="portfolio-status-badge">{{ $project->project_status }}</span>
                    @endif
                  </div>
                  @if ($project->industry === 'Illustrative sample')
                    <p class="portfolio-concept-label">Illustrative concept</p>
                  @elseif ($project->industry)
                    <p class="portfolio-industry">{{ $project->industry }}</p>
                  @endif
                  <h2>{{ $project->title }}</h2>
                  <p>{{ $project->summary }}</p>
                  <a class="portfolio-card-link" href="{{ route('portfolio.show', ['project' => $project->slug]) }}">
                    Explore project <span aria-hidden="true">→</span>
                  </a>
                </div>
              </article>
            @empty
              <div class="project-placeholder portfolio-empty reveal">
                <div>
                  <h2>No projects in this category yet.</h2>
                  <p>New projects will appear here as they are approved for publication.</p>
                  <a class="button button-primary" href="/contact">Discuss Your Project</a>
                </div>
                <figure class="concept-image">
                  <img
                    src="{{ asset('assets/images/dashboard-concept.webp') }}"
                    alt="Illustrative desktop and mobile dashboard concept; not a published BASSIPROG project"
                    width="1152"
                    height="768"
                    loading="lazy"
                  />
                  <figcaption>Illustrative interface concept—not a client case study.</figcaption>
                </figure>
              </div>
            @endforelse
          </div>
          <div class="portfolio-pagination" data-portfolio-pagination>{{ $projects->links() }}</div>
        </div>
      </section>

      <section class="section cta-banner">
        <div class="container cta-box reveal">
          <div>
            <p class="eyebrow eyebrow-dark">Need a digital project built?</p>
            <h2>Let’s shape the next solution around your goals.</h2>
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
