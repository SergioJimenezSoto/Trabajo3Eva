<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Librería</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form action="index.php?controller=Usuario&action=login" method="POST">
        <label>Usuario:</label>
        <input type="text" name="username" required>
        <br><br>
        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <br><br>
        <button type="submit">Entrar</button>
    </form>
    <p>¿No tienes cuenta? <a href="index.php?controller=Usuario&action=registro">Regístrate aquí</a></p>
</body>
</html>