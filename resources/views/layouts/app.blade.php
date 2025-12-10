<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>
</head>
<body>
    <header>
        <nav>
            <!-- Your navbar content -->
        </nav>
    </header>

    <main>
        @yield('content') <!-- This is where the specific page content will be injected -->
    </main>

    <footer>
        <!-- Your footer content -->
    </footer>
</body>
</html>
