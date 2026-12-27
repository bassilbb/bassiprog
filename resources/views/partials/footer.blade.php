<footer class="site-footer">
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
</footer>
