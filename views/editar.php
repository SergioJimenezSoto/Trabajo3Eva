<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Publicación</title>
</head>
<body>
    <h2>Editar Publicación</h2>
    
    <form action="index.php?controller=Publicacion&action=editar&id=<?php echo $publicacion['id']; ?>" method="POST">
        
        <label>Título:</label>
        <input type="text" name="titulo" value="<?php echo $publicacion['titulo']; ?>" required>
        <br><br>

        <label>Precio (€):</label>
        <input type="number" step="0.01" name="precio" value="<?php echo $publicacion['precio']; ?>" required>
        <br><br>

        <label>Dato Extra (Autor o Número):</label>
        <input type="text" name="dato_extra" value="<?php echo $publicacion['dato_extra']; ?>" required>
        <br><br>

        <button type="submit">Actualizar Cambios</button>
    </form>
    
    <br>
    <a href="index.php?controller=Publicacion&action=listar">Cancelar y volver</a>
</body>
</html>