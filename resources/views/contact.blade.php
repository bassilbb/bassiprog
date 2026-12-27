<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'Contact BASSIPROG | Start Your Digital Project',
        'description' => 'Contact BASSIPROG DIGITAL SOLUTIONS to discuss your software, web, automation, UX, or technology consulting project.',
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
          <a href="/portfolio">Projects</a>
          <a href="/insights">Insights</a>
          <a href="/contact" class="active">Contact Us</a>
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
            <p class="eyebrow eyebrow-dark">Contact us</p>
            <h1>Let’s Turn Your Ideas Into Digital Reality.</h1>
          </div>
          <figure class="page-hero-image">
            <img
              src="{{ asset('assets/images/services/technology-consulting.svg') }}"
              alt="Illustration representing technology consulting and project discussions"
              width="640"
              height="420"
              fetchpriority="high"
            />
            <figcaption>Illustrative technology consulting artwork.</figcaption>
          </figure>
        </div>
      </section>

      <section class="section">
        <div class="container contact-grid">
          <div class="contact-panel reveal">
            <h2>Tell us about your project</h2>
            <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
              @csrf
              <input type="text" name="company_website" class="visually-hidden" tabindex="-1" autocomplete="off" aria-hidden="true" />
              @if (session('success'))
                <p class="form-status" role="status">{{ session('success') }}</p>
              @endif
              @if (session('warning'))
                <p class="form-warning" role="status">{{ session('warning') }}</p>
              @endif
              @if ($errors->any())
                <div class="form-errors" role="alert">
                  <p>Please review the highlighted fields and try again.</p>
                </div>
              @endif
              <div class="field-row">
                <label>
                  <span>Full Name</span>
                  <input type="text" name="name" value="{{ old('name') }}" placeholder="Your full name" maxlength="120" required />
                  @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>
                  <span>Company Name</span>
                  <input type="text" name="company" value="{{ old('company') }}" placeholder="Your company" maxlength="150" />
                  @error('company') <span class="field-error">{{ $message }}</span> @enderror
                </label>
              </div>

              <div class="field-row">
                <label>
                  <span>Email Address</span>
                  <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" maxlength="255" required />
                  @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>
                  <span>Phone Number</span>
                  <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Your phone number" maxlength="40" />
                  @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                </label>
              </div>

              <div class="field-row">
                <label>
                  <span>Service Required</span>
                  <select name="service">
                    <option value="">Select a service</option>
                    <option @selected(old('service') === 'Software Development')>Software Development</option>
                    <option @selected(old('service') === 'Web Design & Development')>Web Design &amp; Development</option>
                    <option @selected(old('service') === 'Mobile Application Development')>Mobile Application Development</option>
                    <option @selected(old('service') === 'Web Application Development')>Web Application Development</option>
                    <option @selected(old('service') === 'UI/UX & Product Design')>UI/UX &amp; Product Design</option>
                    <option @selected(old('service') === 'Business Process Automation')>Business Process Automation</option>
                    <option @selected(old('service') === 'Technology Consulting')>Technology Consulting</option>
                    <option @selected(old('service') === 'Other')>Other</option>
                  </select>
                  @error('service') <span class="field-error">{{ $message }}</span> @enderror
                </label>
              </div>

              <label>
                <span>Project Description</span>
                <textarea name="message" rows="5" maxlength="5000" placeholder="Tell us about your goals, requirements, and timeline." required>{{ old('message') }}</textarea>
                @error('message') <span class="field-error">{{ $message }}</span> @enderror
              </label>

              <button type="submit" class="button button-primary submit-btn">Send Enquiry</button>
              <p class="form-privacy-note">Submitting stores your enquiry so it can be reviewed. Please don’t include sensitive personal information. Read the <a href="/privacy-policy">draft privacy information</a>.</p>
            </form>
          </div>

          <aside class="contact-info reveal">
            <div class="contact-visual">
              <img src="{{ asset('assets/images/network-background.webp') }}" alt="" width="1365" height="768" loading="lazy" />
              <div class="contact-visual-message">
                <span>LET’S CONNECT</span>
                <strong>Clear conversations.<br />Practical digital solutions.</strong>
              </div>
              <span class="contact-visual-node node-one" aria-hidden="true"></span>
              <span class="contact-visual-node node-two" aria-hidden="true"></span>
            </div>
            <div class="contact-card">
              <h3>Contact Details</h3>
              <ul>
                @if (config('company.email'))
                  <li><strong>Email:</strong> <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a></li>
                @endif
                @if (config('company.phone'))
                  <li><strong>Phone:</strong> <a href="tel:{{ preg_replace('/[^\d+]/', '', config('company.phone')) }}">{{ config('company.phone') }}</a></li>
                @endif
                @if (config('company.whatsapp'))
                  <li><strong>WhatsApp:</strong> <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('company.whatsapp')) }}">Chat on WhatsApp</a></li>
                @endif
                @if (config('company.address'))
                  <li><strong>Address:</strong> {{ config('company.address') }}</li>
                @elseif (config('company.location'))
                  <li><strong>Location:</strong> {{ config('company.location') }}</li>
                @endif
              </ul>
            </div>
            <div class="contact-card social-card">
              <h3>Social Links</h3>
              @if (config('company.linkedin_url'))
                <div class="social-links">
                  <a href="{{ config('company.linkedin_url') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                </div>
              @endif
            </div>
          </aside>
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
