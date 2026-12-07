<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'ENEAM')</title>
    @vite(['resources/css/public-tailwind.css', 'resources/css/accueil.css', 'resources/js/app.js'])
</head>
<body class="antialised">
    @yield('content')
</body>
</html>