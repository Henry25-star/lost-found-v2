<!doctype html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>@yield('title','Lost & Found') | Lost & Found</title>
   <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
   <header class="topbar">
      <a class="brand" href="{{ route('home') }}">
         <img src="{{ asset('images/logo.webp') }}"
            alt="Lost & Found Logo">
         <span>Lost & Found</span>
      </a>
      <nav>
         <a href="{{ route('home') }}">Home</a><a href="{{ route('items.index') }}">Browse Items</a>
         @auth
         <a href="{{ route('items.create') }}">Report Lost / Found</a><a href="{{ route('items.mine') }}">My Reports</a>
         @if(auth()->user()->role==='admin')<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
         <a href="{{ route('profile') }}">Profile</a>
         <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button class="nav-button">Logout</button></form>
         @else
         <a href="{{ route('login') }}">Login</a><a class="nav-cta" href="{{ route('register') }}">Register</a>
         @endauth
      </nav>
   </header>
   <main class="container">
      @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
      @if($errors->any())<div class="alert error">
         <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
      </div>@endif
      @yield('content')
   </main>
   <footer>Lost & Found Management System · Helping belongings find their owners.</footer>
</body>

</html>