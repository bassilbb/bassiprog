<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    <title>Administrator Login | BASSIPROG</title>
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}" />
    <script src="{{ asset('assets/admin.js') }}" defer></script>
  </head>
  <body class="admin-page admin-login-page">
    <main class="admin-login-layout">
      <section class="admin-login-brand-panel" aria-label="BASSIPROG administrator portal">
        @include('partials.brand', ['class' => 'brand'])
        <div class="admin-login-copy">
          <p class="eyebrow">Secure workspace</p>
          <h1>Good work starts with a clear view.</h1>
          <p>Manage your portfolio and respond to project enquiries from one secure workspace.</p>
        </div>
        <p class="admin-login-caption">BASSIPROG · DIGITAL SOLUTIONS</p>
      </section>
      <section class="admin-login-main" aria-label="Administrator sign in">
        <div class="admin-login-toolbar">
          <a href="/">Return to website</a>
          @include('partials.theme-toggle')
        </div>
        <div class="admin-auth">
          <div class="admin-auth-card">
            <span class="admin-auth-mark" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M7.5 10V7.5a4.5 4.5 0 0 1 9 0V10m-10 0h11a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-11a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                <circle cx="12" cy="15.5" r="1" fill="currentColor" />
              </svg>
            </span>
            <p class="eyebrow eyebrow-dark">Administrator portal</p>
            <h2>Welcome back</h2>
            <p class="admin-auth-intro">Sign in to manage your digital workspace.</p>
            @if ($errors->any())
              <div class="form-errors" role="alert">
                <p>{{ $errors->first() }}</p>
              </div>
            @endif
            <form method="POST" action="{{ route('admin.login.store') }}" class="contact-form">
              @csrf
              <label class="admin-login-field">
                <span>Email address</span>
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus />
              </label>
              <label class="admin-login-field">
                <span>Password</span>
                <span class="admin-password-field">
                  <input id="admin-login-password" type="password" name="password" autocomplete="current-password" required />
                  <button
                    class="admin-password-toggle"
                    type="button"
                    data-password-toggle
                    aria-label="Show password"
                    aria-controls="admin-login-password"
                    aria-pressed="false"
                  >Show</button>
                </span>
              </label>
              <label class="checkbox-label">
                <input type="checkbox" name="remember" value="1" />
                <span>Remember me</span>
              </label>
              <button type="submit" class="button button-primary">Sign in</button>
            </form>
          </div>
          <p class="admin-auth-footnote">Authorized access only · Your account is protected</p>
        </div>
      </section>
    </main>
  </body>
</html>
