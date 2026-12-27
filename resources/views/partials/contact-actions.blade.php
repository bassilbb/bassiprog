@if (config('company.whatsapp'))
  <a
    class="floating-whatsapp"
    href="https://wa.me/{{ preg_replace('/\D+/', '', config('company.whatsapp')) }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat with BASSIPROG on WhatsApp"
  >
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
      <path d="M20 11.5a8 8 0 0 1-11.7 7.1L4 20l1.4-4.1A8 8 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M9.2 8.2c.2-.4.4-.4.7-.4h.5c.2 0 .4 0 .5.4l.7 1.7c.1.3 0 .5-.1.7l-.5.6c-.2.2-.2.4 0 .7.5.8 1.2 1.5 2 2 .3.2.5.2.7 0l.7-.8c.2-.2.4-.3.7-.2l1.7.8c.3.1.5.3.5.5 0 .4-.2 1.2-.8 1.7-.5.5-1.2.7-2 .5-1-.2-2.3-.8-3.8-2.2-1.2-1.1-2-2.4-2.3-3.4-.3-1.1-.1-2 .2-2.6Z" fill="currentColor"/>
    </svg>
    <span>WhatsApp</span>
  </a>
@endif
