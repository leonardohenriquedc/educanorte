<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1d52">
        <meta name="description" content="Conheça os cursos da Educanorte e encontre o próximo passo para a sua formação.">

        <title>@yield('title', 'Educanorte | Educação que transforma vidas')</title>
        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @yield('content')
    </body>
</html>
