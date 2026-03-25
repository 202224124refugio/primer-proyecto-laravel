<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
    <link rel="stylesheet" href="{{ asset('css/formulario.css') }}">
</head>
<body>

    <div class="contenedor">
        <h1>Formulario de usuario</h1>

        <form method="POST" action="/procesar">
            <!-- @csrf si usas Laravel -->

            <label>Nombre:</label>
            <input type="text" name="nombre" required>

            <label>Edad:</label>
            <input type="number" name="edad" required>

            <button type="submit">Enviar</button>
        </form>
    </div>

</body>
</html>