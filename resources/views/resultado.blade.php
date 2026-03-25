<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="{{ asset('css/formulario.css') }}">
</head>
<body>

    <div class="contenedor">
        <h1>Resultado</h1>

        <p class="resultado">{{ $mensaje }}</p>

        <a href="/">Volver</a>
    </div>

</body>
</html>