<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'Registration')</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;margin:20px}
    .container{max-width:720px;margin:0 auto}
    .field{margin-bottom:12px}
    .error{color:#b91c1c;font-size:0.95rem}
    .flash{background:#e6ffed;border:1px solid #a7f3d0;padding:8px;margin-bottom:12px}
    input[type="text"], input[type="email"], input[type="password"], textarea {
      width:100%; padding:8px; box-sizing:border-box;
    }
    label{display:block; font-weight:600; margin-bottom:4px}
    button{padding:10px 14px; cursor:pointer}
  </style>
</head>
<body>
  <div class="container">
    @if(session('error'))
      <div class="flash" style="background:#ffe6e6;border-color:#f8a5a5">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="flash">{{ session('success') }}</div>
    @endif

    @yield('content')
  </div>
</body>
</html>
