<!doctype html>
<html class="no-js" lang="en-GB">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Talk to Takmetra about your next project. Email info@takmetra.com or send us a message — we reply within two working days.">
  <title>Contact Takmetra | Accra, Ghana</title>
  <link rel="shortcut icon" type="image/x-icon" href="/site/assets/images/fav.png">
  <link rel="stylesheet" href="/site/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/site/assets/css/font-awesome-pro.min.css">
  <link rel="stylesheet" href="/site/assets/css/bexon-icons.css">
  <link rel="stylesheet" href="/site/assets/css/animate.min.css">
  <link rel="stylesheet" href="/site/assets/css/main.css">
  <link rel="stylesheet" href="/site/assets/css/takmetra-brand.css">
</head>
<body>
  <header class="header-area header-1 header-absolute section-gap-x">
    <div class="header-bottom">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="header-wrapper">
              <div class="site_logo">
                <a class="logo" href="{{ url('/') }}"><img src="/site/assets/images/logos/takmetra-logo-fullcolor.svg" alt="Takmetra"></a>
              </div>
              <div class="menu-area d-none d-lg-inline-flex align-items-center">
                <nav class="mainmenu">
                  <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/about') }}">About</a></li>
                    <li><a href="{{ url('/services') }}">Services</a></li>
                    <li><a href="{{ url('/insights') }}">Insights</a></li>
                    <li><a href="{{ url('/faq') }}">FAQ</a></li>
                    <li class="current-menu-item"><a href="{{ url('/contact') }}">Contact</a></li>
                  </ul>
                </nav>
              </div>
              <div class="header_right_info d-flex align-items-center">
                <a class="tj-primary-btn d-none d-xl-inline-flex" href="{{ url('/contact') }}">
                  <span class="btn-text"><span>Let’s talk</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main class="site-main" style="padding-top: 8rem; padding-bottom: 4rem;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="sec-heading style-2 mb-4">
            <span class="sub-title">Contact us</span>
            <h1 class="sec-title">Let’s talk about your next decision.</h1>
            <p class="desc">Tell us a little about what you need. We reply within two working days.</p>
          </div>

          @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
          @endif

          <ul class="mb-4" style="list-style: none; padding: 0; color: #5B6670;">
            <li>Email: <a href="mailto:info@takmetra.com">info@takmetra.com</a></li>
            <li>Phone / WhatsApp: +233 XX XXX XXXX</li>
            <li>Office: Accra, Ghana</li>
            <li>Hours: Monday–Friday, 08:30–17:00 GMT</li>
          </ul>

          <form method="post" action="{{ route('site.contact.store') }}" class="tj-contact-form" novalidate>
            @csrf
            <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
              <label>Company website<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="row row-gap-3">
              <div class="col-md-6">
                <label class="form-label" for="name">Full name *</label>
                <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-md-6">
                <label class="form-label" for="organisation">Organisation</label>
                <input class="form-control" id="organisation" name="organisation" value="{{ old('organisation') }}">
              </div>
              <div class="col-md-6">
                <label class="form-label" for="email">Email *</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-md-6">
                <label class="form-label" for="phone">Phone</label>
                <input class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
              </div>
              <div class="col-12">
                <label class="form-label" for="interest">I’m interested in *</label>
                <select class="form-select @error('interest') is-invalid @enderror" id="interest" name="interest" required>
                  <option value="">Select…</option>
                  @foreach ([
                    'Data Science & Analytics',
                    'Research & Policy Advisory',
                    'Education & Training',
                    'Business Development Solutions',
                    'Tender or proposal',
                    'Other',
                  ] as $option)
                    <option @selected(old('interest') === $option)>{{ $option }}</option>
                  @endforeach
                </select>
                @error('interest')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <label class="form-label" for="message">Message *</label>
                <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" minlength="20" required>{{ old('message') }}</textarea>
                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input @error('consent') is-invalid @enderror" type="checkbox" value="1" id="consent" name="consent" @checked(old('consent')) required>
                  <label class="form-check-label" for="consent">
                    I agree that Takmetra may use these details to respond to my enquiry, as described in the <a href="{{ url('/privacy-policy') }}">Privacy policy</a>.
                  </label>
                  @error('consent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="tj-primary-btn">
                  <span class="btn-text"><span>Send message</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </main>

  <footer class="tj-footer-section" style="padding: 2rem 0; color: #fff;">
    <div class="container">
      <p class="mb-0">© 2026 Takmetra Consulting Ltd. All rights reserved. · <a href="{{ url('/privacy-policy') }}">Privacy policy</a></p>
      <p class="mb-0" style="color:#8B93A7;">Interested in working with us? <a href="mailto:careers@takmetra.com">careers@takmetra.com</a></p>
    </div>
  </footer>
</body>
</html>
