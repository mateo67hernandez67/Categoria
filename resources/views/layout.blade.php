<!DOCTYPE html>
<html>
    <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
            rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Mipht37CMZZQ5oXLH2yaXMJ2w8e2ZHt17GpT4jmmdRuNHDt"
            crossorigin="anonymous">
            <title>Document</title>
            @yield('css')
            <title>@yield('title')</title>
</head>
<body>

    <div class="container">
        <a href="{{ url('/') }}">Inicio</a> |
        <a href="{{ url('categorias') }}">Categorias</a>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-jlCDi7MgGQl2Z7Qgab0q1WQ/Qq2a4Gc6BM0thvEMVjHnFYGF0rmFcozFSxQBwHK0"
            crossorigin="anonymous"></script>

    @yield('js')

    <script> src="https://code.jquery.com/jquery-3.6.0.js"</script>
</body>
</html>