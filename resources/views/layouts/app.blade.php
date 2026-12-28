<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Movie')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f8fb;
            color: #252536;
        }

        nav {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #7657d9;
            text-decoration: none;
        }

        nav a {
            text-decoration: none;
            color: #555;
            margin-left: 22px;
            font-size: 14px;
        }

        nav a:hover {
            color: #7657d9;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 45px 8%;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #888;
            font-size: 13px;
            margin-top: 40px;
        }
    </style>

    @yield('styles')
</head>
<body>

    <nav>
        <a href="{{ route('home') }}" class="logo">Movie.</a>

        <div>
            <a href="{{ route('home') }}">Home</a>
            <a href="#">Movies</a>
            <a href="#">About</a>
        </div>
    </nav>

    @yield('content')

    <footer>
        &copy; {{ date('Y') }} Movie. All rights reserved.
    </footer>

</body>
</html>