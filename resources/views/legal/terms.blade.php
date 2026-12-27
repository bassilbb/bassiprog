<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    @include('partials.seo', [
        'title' => 'Terms of Service | BASSIPROG DIGITAL SOLUTIONS',
        'description' => 'Draft terms information for the BASSIPROG DIGITAL SOLUTIONS website.',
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
        <p class="eyebrow eyebrow-dark">Terms of service</p>
        <h1>Website terms</h1>
        <div class="legal-notice" role="note">
          <strong>Draft — business and legal review required before launch.</strong>
          <p>This page is not a complete set of website or service terms.</p>
        </div>
        <h2>Website information</h2>
        <p>Website content is provided for general information about BASSIPROG DIGITAL SOLUTIONS and its services. A project enquiry does not itself create a service agreement.</p>
        <h2>Details to confirm</h2>
        <p>Before publication, add the company’s legal identity, applicable jurisdiction, intellectual property terms, acceptable use rules, liability provisions, and a contact for notices.</p>
        <a href="/">Return to the home page</a>
      </div>
    </main>
    @include('partials.footer')
    @include('partials.contact-actions')
  </body>
</html>
