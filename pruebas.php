<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label for="nombre">nombre: </label>
        <input type="text" id="nombre" name="inputnomb">

        <label for="apellido">apellido: </label>
        <input type="text" id="apellido" name="inputape">

        <button type="submit">Enviar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = trim($_POST['inputnomb'] ?? '');
        $apellido = trim($_POST['inputape'] ?? '');

        if ($nombre !== '' && $apellido !== '') {
            echo '<p>campos necesarios</p>';
        } else {
            echo '<p>faltan campos</p>';
        }
    }

    $pass = "1234";
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    echo "<p>$hash</p>";

    $inputcontra = "1234";
    if (password_verify($inputcontra, $hash)) {
        echo "<p>contraseña correcta</p>";
    } else {
        echo "<p>contraseña incorrecta</p>";
    }
    ?>
</body>
</html>