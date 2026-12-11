@extends('layouts.guest')

@section('title', 'Login page')

@section('content')
          <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh">
          <div class="d-flex flex-column justify-content-between">
            <div class="row justify-content-center">
              <div class="col-lg-6 col-md-10">
                <div class="card card-default mb-0" style="border-radius:16px;">
                  <div class="gradient-header"></div>
                  <div class="card-body px-5 pb-5 pt-4">

                    <div class="text-center mb-4">
                      <div class="app-brand w-100 d-flex justify-content-center border-bottom-0">
                        <a class="w-auto pl-0 d-flex flex-column align-items-center" href="#">
                          @if(isset($organization) && $organization && $organization->logo)
                            <img src="{{ asset('storage/' . $organization->logo) }}" alt="{{ $organization->organization_name }} Logo" style="max-width:180px; height:auto; display:block; margin-bottom:8px;">
                          @elseif(isset($organization) && $organization)
                            <span class="brand-name text-dark" style="font-size:22px; font-weight:700;">
                              {{ $organization->organization_name }}
                            </span>
                            <small class="text-muted">Logo</small>
                          @else
                            <span class="brand-name text-dark" style="font-size:22px; font-weight:700;">Reliowork</span>
                          @endif
                        </a>
                      </div>
                    </div>

                    <h4 class="text-dark text-center mb-3">Sign in to your account</h4>

                    @include('partials.errors')
                    @if(session('error'))
                      <div class="alert alert-danger py-1 px-2 small mb-3">{{ session('error') }}</div>
                    @endif
                    @if(request('error'))
                      <div class="alert alert-danger py-1 px-2 small mb-3">{{ request('error') }}</div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                      @csrf
                      <div class="row">
                        <div class="form-group col-md-12 mb-4">
                          <input type="email" class="form-control input-lg" id="email" name="email" aria-describedby="emailHelp"
                            placeholder="Enter email" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group col-md-12 ">
                          <div class="input-group">
                            <input type="password" class="form-control input-lg" id="password" name="password" placeholder="Enter Password" required>
                            <div class="input-group-append">
                              <button class="btn btn-outline-secondary" type="button" id="toggle-login-password" tabindex="-1">
                                <i class="mdi mdi-eye-off"></i>
                              </button>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-12">

                          <div class="d-flex justify-content-between mb-3">

                            <div class="custom-control custom-checkbox mr-3 mb-3">
                              <input type="checkbox" class="custom-control-input" id="customCheck2" name="remember">
                              <label class="custom-control-label" for="customCheck2">Remember me</label>
                            </div>

                            <a class="text-color" href="{{ route('password.request') }}"> Forgot password? </a>

                          </div>

                          <button type="submit" class="btn btn-primary btn-pill mb-4">Sign In</button>

                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

    <script>
      (function () {
        var input = document.getElementById('password');
        var btn = document.getElementById('toggle-login-password');
        if (!input || !btn) return;

        btn.addEventListener('click', function () {
          var icon = this.querySelector('i');
          if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
              icon.classList.remove('mdi-eye-off');
              icon.classList.add('mdi-eye');
            }
          } else {
            input.type = 'password';
            if (icon) {
              icon.classList.remove('mdi-eye');
              icon.classList.add('mdi-eye-off');
            }
          }
        });
      })();
    </script>
@endsection
