<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container py-4">
        <header class="mb-4">
        <img src="{{ asset('img/transparent-premiere.png') }}" alt="Estreno de la película Transparent"
                class="img-fluid rounded shadow-sm mb-3" style="width: 100%; max-height: 320px; object-fit: cover;">
            @yield('header')
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-top mt-5 py-3 text-center text-muted">
            @yield('footer')
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>

</html>
