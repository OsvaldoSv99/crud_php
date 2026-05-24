<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Alumno</title>
</head>
<body>
   
    <h1>Nuevo Alumno</h1>
    <a href="index.php">Regresar</a>
    <form action="metodos/store.php" method="POST">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required>
        <br>
        <label for="nocontrol">No Control:</label>
        <input type="number" name="nocontrol" id="nocontrol" required>
        <br>
        <button type="submit" name="guardar">Guardar</button>
    </form>
</body>
</html>