<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Admin Login — Himalaya Infra Projects</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=20261208admin2" />
</head>
<body class="admin-auth-body">
  <main class="admin-auth-shell">
    <div class="admin-auth-split">
      <!-- LEFT: ARCHITECTURAL MOCKUP SHOWCASE -->
      <div class="admin-auth-mockup">
        <img src="{{ asset('assets/hero-architecture.jpg') }}" alt="Himalaya Infra architectural landmark" class="admin-mockup-bg" />
        <div class="admin-mockup-scrim"></div>
        <div class="admin-mockup-content">
          <span class="section-pill">
            <span class="pill-dot" aria-hidden="true"></span>
            HIMALAYA INFRA &middot; NAGPUR
          </span>
          <h2>Command Center for <span class="text-gold">Landmark</span> Developments.</h2>
          <p>Manage residential &amp; commercial listings, press archives, career applications, and client enquiries from one unified workspace.</p>

          <div class="admin-mockup-preview">
            <div class="admin-mockup-bar">
              <span></span><span></span><span></span>
            </div>
            <div class="admin-mockup-grid">
              <div class="admin-mockup-tile">
                <small>Portfolio</small>
                <strong>30+ Landmarks</strong>
              </div>
              <div class="admin-mockup-tile">
                <small>Legacy</small>
                <strong>Est. 1987</strong>
              </div>
              <div class="admin-mockup-tile">
                <small>Families</small>
                <strong>3,500+ Homes</strong>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: SIGN-IN FORM -->
      <div class="admin-auth-card">
        <div class="admin-auth-brand">
          <a href="{{ route('home') }}" aria-label="Himalaya Infraprojects Home">
            <img src="{{ asset('assets/logo (1).png') }}" alt="Himalaya Infraprojects" class="admin-auth-logo" />
          </a>
          <span class="section-tag tag-gold">ADMIN PORTAL</span>
          <h1>Sign In to Dashboard</h1>
          <p>Enter your administrator credentials to continue.</p>
        </div>

        @if ($errors->any())
          <div class="admin-auth-alert" role="alert">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="admin-auth-form">
          @csrf

          <div class="admin-field">
            <label for="email">Email Address</label>
            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email') }}"
              required
              autofocus
              autocomplete="email"
              placeholder="admin@himalayainfra.com"
            />
          </div>

          <div class="admin-field">
            <label for="password">Password</label>
            <div class="admin-password-wrap">
              <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
              />
              <button type="button" class="admin-pw-toggle" id="adminPwToggle" aria-label="Show password">Show</button>
            </div>
          </div>

          <label class="admin-remember">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} />
            <span>Keep me signed in</span>
          </label>

          <button type="submit" class="btn btn-gold btn-full">Sign In &rarr;</button>
        </form>

        <div class="admin-auth-footer">
          <a href="{{ route('home') }}">&larr; Back to Himalaya Infra Website</a>
        </div>
      </div>
    </div>
  </main>

  <script>
    const pwToggle = document.getElementById('adminPwToggle');
    const pwInput = document.getElementById('password');
    if (pwToggle && pwInput) {
      pwToggle.addEventListener('click', () => {
        const isHidden = pwInput.type === 'password';
        pwInput.type = isHidden ? 'text' : 'password';
        pwToggle.textContent = isHidden ? 'Hide' : 'Show';
      });
    }
  </script>
  <script src="{{ asset('js/app.js') }}?v=20261208laravel" defer></script>
</body>
</html>
