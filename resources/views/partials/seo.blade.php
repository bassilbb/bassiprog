<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}" />
<meta name="robots" content="index, follow" />
<link rel="canonical" href="{{ url()->current() }}" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="BASSIPROG DIGITAL SOLUTIONS" />
<meta property="og:title" content="{{ $title }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:image" content="{{ $image ?? asset('assets/images/brand/bassiprog-logo.png') }}" />
<meta name="twitter:card" content="{{ isset($image) ? 'summary_large_image' : 'summary' }}" />
<meta name="twitter:site" content="@bassiprog" />
<meta name="twitter:title" content="{{ $title }}" />
<meta name="twitter:description" content="{{ $description }}" />
<meta name="twitter:image" content="{{ $image ?? asset('assets/images/brand/bassiprog-logo.png') }}" />
@isset($image)
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
@endisset
@isset($structuredData)
  <script type="application/ld+json">@json($structuredData)</script>
@endisset
@if (config('company.analytics_id'))
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('company.analytics_id') }}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', @json(config('company.analytics_id')), { anonymize_ip: true });
  </script>
@endif
