<?php 
// Recuperamos el color de la cookie o ponemos blanco por defecto
$color = $_COOKIE['color_fondo'] ?? '#ffffff'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo - Librería</title>
</head>
<body style="background-color: <?php echo $color; ?>; font-family: Arial, sans-serif;">

    <!-- BLOQUE DE CABECERA Y SESIÓN[cite: 1] -->
    <div style="float: right; margin: 20px; padding: 10px; border: 1px solid #ccc; background: rgba(255,255,255,0.5);">
        <?php if (isset($_SESSION['usuario'])): ?>
            <span>Hola, <strong><?php echo $_SESSION['usuario']; ?></strong></span> | 
            
            <!-- Selector de color para la persistencia[cite: 1] -->
            <form action="index.php?controller=Usuario&action=cambiarColor" method="POST" style="display: inline;">
                <input type="color" name="color_fondo" value="<?php echo $color; ?>">
                <button type="submit">Color</button>
            </form> | 
            
            <a href="index.php?controller=Usuario&action=logout">Salir</a>
        <?php else: ?>
            <a href="index.php?controller=Usuario&action=login">Iniciar Sesión</a>
        <?php endif; ?>
    </div>

    <h1>Catálogo de la Librería</h1>

    <!-- OPCIONES EXCLUSIVAS PARA USUARIOS LOGUEADOS[cite: 1] -->
    <?php if (isset($_SESSION['usuario'])): ?>
        <p style="margin-bottom: 20px;">
            <a href="index.php?controller=Publicacion&action=crear" style="background: #4CAF50; color: white; padding: 10px; text-decoration: none; border-radius: 5px;">
                + Añadir Libro/Revista
            </a>
        </p>
    <?php endif; ?>

    <!-- TABLA DE DATOS[cite: 1] -->
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: white;">
        <thead>
            <tr style="background-color: #eee;">
                <th>Título</th>
                <th>Precio</th>
                <th>Información Específica</th>
                <?php if (isset($_SESSION['usuario'])): ?>
                    <th>Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($publicaciones as $p): ?>
                <tr>
                    <!-- Llamamos a los métodos de los objetos (Herencia)[cite: 1] -->
                    <td><?php echo $p->getTitulo(); ?></td>
                    <td><?php echo number_format($p->getPrecio(), 2); ?>€</td>
                    <td><?php echo $p->getDatoEspecifico(); ?></td>
                    
                    <?php if (isset($_SESSION['usuario'])): ?>
                        <td style="text-align: center;">
                            <a href="index.php?controller=Publicacion&action=editar&id=<?php echo $p->getId(); ?>">Editar</a> | 
                            <a href="index.php?controller=Publicacion&action=eliminar&id=<?php echo $p->getId(); ?>" 
                               style="color: red;" 
                               onclick="return confirm('¿Estás seguro de que quieres eliminar esta publicación?')">
                               Borrar
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>