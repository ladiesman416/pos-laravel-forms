<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | POS System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f4f4; }
        nav { background: #2c3e50; padding: 12px 20px; }
        nav a { color: #fff; text-decoration: none; margin-right: 20px; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 900px; margin: 30px auto; background: #fff; padding: 20px 30px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: middle; }
        th { background: #2c3e50; color: #fff; }
        label { display: block; margin-top: 14px; font-weight: bold; }
        input[type=text], input[type=email], input[type=file] { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .btn { display: inline-block; background: #2c3e50; color: #fff; padding: 8px 14px; border: none; text-decoration: none; cursor: pointer; margin-top: 16px; }
        .btn-small { padding: 4px 10px; margin-top: 0; font-size: 14px; }
        .error { color: #c0392b; font-size: 14px; margin-top: 4px; }
        .success { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 16px; }
        .avatar { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('customers') }}">Customer Accounts</a>
        <a href="{{ route('users') }}">User Accounts</a>
    </nav>

    <main>
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>