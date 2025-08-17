<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Contacto</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    $errores = [];
    $mensajeExito = "";

    if (isset($_POST['enviar'])) {
        $nombre = trim($_POST['nombre']);
        $correo = trim($_POST['correo']);
        $mensaje = trim($_POST['mensaje']);

        if (empty($nombre)) {
            $errores[] = "Por favor ingresa un nombre.";
        }
        if (empty($correo)) {
            $errores[] = "Por favor ingresa un correo.";
        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El correo no es válido.";
        }
        if (empty($mensaje)) {
            $errores[] = "Por favor ingresa el mensaje.";
        }

        if (count($errores) === 0) {
            $mensajeExito = "Enviado Correctamente";
        }
    }
    ?>

    <form action="" method="POST">
        <input type="text" name="nombre" placeholder="Nombre:" value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>">
        <input type="email" name="correo" placeholder="Correo:" value="<?= isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : '' ?>">
        <textarea name="mensaje" placeholder="Mensaje:"><?= isset($_POST['mensaje']) ? htmlspecialchars($_POST['mensaje']) : '' ?></textarea>

        <?php if (!empty($errores)): ?>
            <div class="error">
                <?php foreach ($errores as $error): ?>
                    <?= $error ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($mensajeExito)): ?>
            <div class="success">
                <?= $mensajeExito ?>
            </div>
        <?php endif; ?>

        <button type="submit" name="enviar">Enviar Correo</button>
    </form>
</body>
</html>