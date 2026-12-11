<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  @hasSection('description')
    <meta name="description" content="@yield('description')" />
  @endif

  <title>@yield('title', 'Reliowork')</title>

  @php
    $__settings = isset($organization) && $organization
        ? \App\Models\Setting::where('organization_id', $organization->id)->first()
        : null;
  @endphp
  @if($__settings && $__settings->favicon_path)
    <link href="{{ asset('storage/'.$__settings->favicon_path) }}" rel="shortcut icon" />
  @else
    <link href="{{ url('assets/images/logo/favicon.png') }}" rel="shortcut icon" />
  @endif

  <link href="https://fonts.googleapis.com/css?family=Karla:400,700|Roboto" rel="stylesheet">
  <link href="{{ url('assets/plugins/material/css/materialdesignicons.min.css') }}" rel="stylesheet" />
  <link href="{{ url('assets/plugins/simplebar/simplebar.css') }}" rel="stylesheet" />
  <link href="{{ url('assets/plugins/nprogress/nprogress.css') }}" rel="stylesheet" />
  <link id="main-css-href" rel="stylesheet" href="{{ url('assets/css/style.css') }}" />
  <script src="{{ url('assets/plugins/nprogress/nprogress.js') }}"></script>

  <style>
    /* Accent strip along the top of guest-page cards */
    .gradient-header {
      background-color: var(--secondary);
      height: 6px;
      width: 100%;
      border-radius: 10px 10px 0 0;
    }
  </style>
  @stack('styles')
</head>
<body class="bg-light-gray" id="body">
@yield('content')
@stack('scripts')
</body>
</html>
