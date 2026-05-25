<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/form.css">
    <title>Agregar Alumno</title>
</head>
<body>
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">Regresar</a>
        </div>
        
        <h1>Agregar Nuevo Alumno</h1>
        
        <?php if (isset($error)): ?>
            <div class="mensaje error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="index.php?action=store">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Ingresa el nombre del alumno">
            </div>
            
            <div class="form-group">
                <label for="nocontrol">No. Control:</label>
                <input type="text" id="nocontrol" name="nocontrol" required placeholder="Ingresa el número de control">
            </div>
            
            <div class="botones">
                <button type="submit" name="guardar">Guardar</button>
                <a href="index.php" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
