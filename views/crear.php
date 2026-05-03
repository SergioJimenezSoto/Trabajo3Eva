<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir Publicación</title>
</head>
<body>
    <h2>Añadir Nuevo Libro o Revista</h2>
    
    <form action="index.php?controller=Publicacion&action=crear" method="POST">
        <label>Tipo de publicación:</label>
        <select name="tipo" required>
            <option value="Libro">Libro</option>
            <option value="Revista">Revista</option>
        </select>
        <br><br>

        <label>Título:</label>
        <input type="text" name="titulo" required>
        <br><br>

        <label>Precio (€):</label>
        <input type="number" step="0.01" name="precio" required>
        <br><br>

        <label>Dato Extra (Autor para libros, Número para revistas):</label>
        <input type="text" name="dato_extra" required>
        <br><br>

        <button type="submit">Guardar Publicación</button>
    </form>
    
    <br>
    <a href="index.php?controller=Publicacion&action=listar">Volver al catálogo</a>
</body>
</html>