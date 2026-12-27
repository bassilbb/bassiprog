<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'Privacy Policy | BASSIPROG DIGITAL SOLUTIONS',
        'description' => 'Draft privacy information about project enquiry data submitted to BASSIPROG DIGITAL SOLUTIONS.',
    ])
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}" />
  </head>
  <body>
    <main class="section legal-page">
      <div class="container narrow">
        <div class="legal-page-toolbar">
          <a href="/">BASSIPROG</a>
          @include('partials.theme-toggle')
        </div>
        <p class="eyebrow eyebrow-dark">Privacy policy</p>
        <h1>Privacy information</h1>
        <div class="legal-notice" role="note">
          <strong>Draft — business review required before launch.</strong>
          <p>This page describes the enquiry form’s current behavior, but it is not a complete legal privacy notice.</p>
        </div>
        <h2>Information submitted</h2>
        <p>The project enquiry form can collect your name, company, email, phone number, requested service, budget, timeline, and message.</p>
        <h2>How the information is used</h2>
        <p>Submitted enquiries are stored by this application so they can be reviewed and answered. Do not include passwords, payment details, health records, or other sensitive information in the form.</p>
        @if (config('company.enquiry_notification_email'))
          <p>Enquiry details are also sent to the configured business notification address. The mail provider and its data handling should be identified in the final notice.</p>
        @endif
        <h2>Details to confirm</h2>
        <p>Before publication, the business should add its legal identity and contact details, data retention period, hosting and service providers, applicable jurisdiction and rights process, and any analytics or cookie use.</p>
        <a href="/">Return to the home page</a>
      </div>
    </main>
    @include('partials.footer')
    @include('partials.contact-actions')
  </body>
</html>
