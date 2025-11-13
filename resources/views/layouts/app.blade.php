<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>@yield('title','Secure vs Insecure')</title>
  <link rel="stylesheet" href="/css/app.css">
</head>
<body>
  <nav class="nav">
    <a href="/insecure">Insecure App</a> |
    <a href="/secure">Secure App</a> |
    <a href="/">Home</a> |
    @auth
      Hello {{ auth()->user()->name }} |
      <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf <button class="btn" type="submit">Logout</button></form>
    @else
      <a href="{{ route('login.show') }}">Login</a> | <a href="{{ route('register.show') }}">Register</a>
    @endauth
    <span style="float:right"><a href="/admin">Admin</a></span>
  </nav>

  <main class="container">
    @if($errors->any())
      <div class="alert">{{ $errors->first() }}</div>
    @endif
    @yield('content')
  </main>
</body>
</html>
