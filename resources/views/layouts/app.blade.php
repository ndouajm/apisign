<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Signature electronique</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    

    <!-- Styles -->
    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body>
    
    <div id="app">
        <nav class="navbar navbar-light bg-success">
            <div class="container ">
                <div class="bg-white p-2 rounded" style="width: 12%">
                    <a class="navbar-brand" href="#">
                        <img src="{{ asset('Ynov.png') }}" alt="" class="img-fluid">
                    </a>
                </div>
            </div>
        </nav>
        <main class="py-4 d-flex flex-column justify-content-center align-items-center">
            @yield('content')
        </main>
        <nav class="navbar navbar-light bg-success position-fixed w-100 bottom-0">
            <div class="container">
                <div class="text-center text-white m-auto">&copy; 2025 Yako Africa Assurances Vie - Tous droits réservés</div>
            </div>
        </nav>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts supplémentaires pour les pages enfants -->
    @yield('scripts')
</body>
</html>