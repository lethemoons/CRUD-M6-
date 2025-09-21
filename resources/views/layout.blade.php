<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Portfolio</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">

</head>
<body>
    <header>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('portfolio') }}">Portfolio</a>
            <a href="{{ route('cv') }}">CV</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="{{ route('profiles.index') }}">Profile</a>
</li>

        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Adinda Web for Database Class </p>
    </footer>
</body>
</html>
