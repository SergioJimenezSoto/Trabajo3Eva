<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Librería</title>
</head>
<?php $color = $_COOKIE['color_fondo'] ?? '#ffffff'; ?>
<body style="background-color: <?php echo $color; ?>;">

    <h2>Registro de nuevo usuario</h2>

    <!-- Si hay un error (como el de usuario duplicado), lo mostramos aquí[cite: 1] -->
    <?php if (isset($error)): ?>
        <p style="color: red; font-weight: bold; border: 1px solid red; padding: 10px; display: inline-block;">
            <?php echo $error; ?>
        </p>
    <?php endif; ?>

    <form action="index.php?controller=Usuario&action=registro" method="POST">
        <label>Nombre de usuario:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Registrarse</button>
    </form>
    
    <p>¿Ya tienes cuenta? <a href="index.php?controller=Usuario&action=login">Inicia sesión aquí</a></p>
    <p><a href="index.php">Volver al catálogo</a></p>

</body>
</html>