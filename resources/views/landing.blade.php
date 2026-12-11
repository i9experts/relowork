@extends('layouts.guest')

@section('title', 'Charity and Aid Management | Reliowork')
@section('description', 'Reliowork helps charities and aid organizations register families, run needs surveys, manage aid programs, track donations and coordinate volunteers in one place.')

@push('styles')
  <style>
    .landing-header {
      border-bottom: 1px solid var(--light);
    }
    .landing-logo {
      height: 64px;
      width: auto;
    }
    .landing-nav-link {
      color: var(--dark);
    }
    .landing-nav-link:hover,
    .landing-nav-link:focus {
      color: var(--primary);
      text-decoration: none;
    }
    .landing-hero-logo {
      max-width: 100%;
      height: auto;
    }
    .landing-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 48px;
      height: 48px;
      color: var(--primary);
      background-color: var(--light);
      font-size: 1.5rem;
    }
    .landing-step-number {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      color: var(--white);
      background-color: var(--primary);
      font-weight: 700;
    }
    .landing-card {
      border-radius: 16px;
      overflow: hidden;
    }
  </style>
@endpush

@section('content')
  <header class="landing-header bg-white">
    <div class="container d-flex align-items-center justify-content-between py-3">
      <a href="{{ route('root') }}" aria-label="Reliowork home">
        <img src="{{ url('assets/images/logo/relowork-dark-logo.png') }}" alt="Reliowork" class="landing-logo">
      </a>

      <nav aria-label="Main" class="d-none d-md-flex align-items-center">
        <a class="landing-nav-link mx-3" href="#features">Features</a>
        <a class="landing-nav-link mx-3" href="#security">Data privacy</a>
        <a class="landing-nav-link mx-3" href="#how-it-works">How it works</a>
      </nav>

      <div class="d-flex align-items-center">
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-pill mr-2">Log in</a>
        <a href="{{ route('organization.register') }}" class="btn btn-primary btn-pill d-none d-sm-inline-block">Register</a>
      </div>
    </div>
  </header>

  <main>
    {{-- Hero --}}
    <section class="bg-white py-5">
      <div class="container py-5">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <p class="text-primary font-weight-bold mb-3">Work That Brings Relief.</p>
            <h1 class="text-dark font-weight-bold mb-4">Run your charity's aid work in one place</h1>
            <p class="lead mb-5">
              Reliowork helps charities and aid organizations register the families they support,
              assess their needs, run aid programs, track donations and spending, and coordinate volunteers,
              without spreadsheets and paper files.
            </p>
            <div class="d-flex flex-wrap">
              <a href="{{ route('organization.register') }}" class="btn btn-primary btn-pill btn-lg mr-3 mb-3">
                Register your organization <i class="mdi mdi-arrow-right" aria-hidden="true"></i>
              </a>
              <a href="{{ route('login') }}" class="btn btn-outline-primary btn-pill btn-lg mb-3">Log in</a>
            </div>
          </div>
          <div class="col-lg-6 text-center d-none d-lg-block">
            <img src="{{ url('assets/images/logo/relowork-dark-logo.png') }}" alt="" class="landing-hero-logo">
          </div>
        </div>
      </div>
    </section>

    {{-- Features --}}
    <section id="features" class="py-5">
      <div class="container py-5">
        <div class="text-center mb-5">
          <h2 class="text-dark font-weight-bold mb-3">Everything your team needs</h2>
          <p class="lead mb-0">From the first home visit to the final report.</p>
        </div>

        @php
          $features = [
            ['icon' => 'mdi-home-heart', 'title' => 'Family registry', 'text' => 'Register families with their members, CNIC, income and Zakat eligibility, each with its own family code.'],
            ['icon' => 'mdi-clipboard-text-outline', 'title' => 'Needs surveys', 'text' => 'Record household assessments: members, assets, needs, photos, consent and recommended support.'],
            ['icon' => 'mdi-charity', 'title' => 'Aid programs', 'text' => 'Plan programs with a budget, assign families and volunteers, and attach supporting documents.'],
            ['icon' => 'mdi-cash-multiple', 'title' => 'Financial management', 'text' => 'Record donations, expenses and disbursements, see income against spending, and export to CSV.'],
            ['icon' => 'mdi-account-group', 'title' => 'Volunteers', 'text' => 'Give volunteers their own logins, track their roles and availability, and assign them to programs.'],
            ['icon' => 'mdi-file-chart', 'title' => 'Reports', 'text' => 'Generate reports for your board and donors, and download them as CSV or PDF.'],
          ];
        @endphp

        <div class="row">
          @foreach($features as $feature)
            <div class="col-md-6 col-lg-4 mb-4">
              <div class="card card-default landing-card h-100 mb-0">
                <div class="card-body p-4">
                  <span class="landing-icon rounded-circle mb-3" aria-hidden="true">
                    <i class="mdi {{ $feature['icon'] }}"></i>
                  </span>
                  <h3 class="h4 text-dark mb-2">{{ $feature['title'] }}</h3>
                  <p class="mb-0">{{ $feature['text'] }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    {{-- Data privacy --}}
    <section id="security" class="bg-white py-5">
      <div class="container py-5">
        <div class="text-center mb-5">
          <h2 class="text-dark font-weight-bold mb-3">Your data stays yours</h2>
          <p class="lead mb-0">Built for organizations that handle sensitive information about vulnerable families.</p>
        </div>

        @php
          $assurances = [
            ['icon' => 'mdi-shield-lock-outline', 'title' => 'Kept separate', 'text' => 'Each organization only ever sees its own families, programs and finances.'],
            ['icon' => 'mdi-account-key', 'title' => 'Role-based access', 'text' => 'Decide exactly what each team member and volunteer can view, add, change or export.'],
            ['icon' => 'mdi-web', 'title' => 'Your own web address', 'text' => 'Your team signs in at your organization\'s own address, with your own logo.'],
          ];
        @endphp

        <div class="row">
          @foreach($assurances as $item)
            <div class="col-md-4 mb-4 text-center">
              <span class="landing-icon rounded-circle mb-3" aria-hidden="true">
                <i class="mdi {{ $item['icon'] }}"></i>
              </span>
              <h3 class="h4 text-dark mb-2">{{ $item['title'] }}</h3>
              <p class="mb-0">{{ $item['text'] }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    {{-- How it works --}}
    <section id="how-it-works" class="py-5">
      <div class="container py-5">
        <div class="text-center mb-5">
          <h2 class="text-dark font-weight-bold mb-3">Get started in three steps</h2>
        </div>

        @php
          $steps = [
            ['title' => 'Register your organization', 'text' => 'Enter your organization\'s details and choose its web address.'],
            ['title' => 'Verify your email', 'text' => 'Confirm the one-time code we send to your organization\'s email.'],
            ['title' => 'Add your team', 'text' => 'Sign in, add your volunteers and staff, and start registering families.'],
          ];
        @endphp

        <ol class="row list-unstyled mb-0">
          @foreach($steps as $i => $step)
            <li class="col-md-4 mb-4">
              <div class="card card-default landing-card h-100 mb-0">
                <div class="gradient-header"></div>
                <div class="card-body p-4">
                  <span class="landing-step-number rounded-circle mb-3" aria-hidden="true">{{ $i + 1 }}</span>
                  <h3 class="h4 text-dark mb-2">{{ $step['title'] }}</h3>
                  <p class="mb-0">{{ $step['text'] }}</p>
                </div>
              </div>
            </li>
          @endforeach
        </ol>
      </div>
    </section>

    {{-- Closing call to action --}}
    <section class="bg-white py-5">
      <div class="container py-5 text-center">
        <h2 class="text-dark font-weight-bold mb-3">Ready to bring your aid work together?</h2>
        <p class="lead mb-5">Register your organization and invite your team.</p>
        <a href="{{ route('organization.register') }}" class="btn btn-primary btn-pill btn-lg">
          Register your organization <i class="mdi mdi-arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </section>
  </main>

  <footer class="py-4">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between">
      <p class="mb-3 mb-md-0">&copy; {{ now()->year }} Reliowork. Work That Brings Relief.</p>
      <nav aria-label="Footer" class="d-flex">
        <a class="landing-nav-link mx-3" href="{{ route('login') }}">Log in</a>
        <a class="landing-nav-link mx-3" href="{{ route('organization.register') }}">Register</a>
      </nav>
    </div>
  </footer>
@endsection
