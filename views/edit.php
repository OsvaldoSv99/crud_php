<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/form.css">
    <title>Editar Alumno</title>
</head>
<body>
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">Regresar</a>
        </div>
        
        <h1>Editar Alumno</h1>
        
        <?php if (isset($error)): ?>
            <div class="mensaje error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($alumno)): ?>
            <form method="POST" action="index.php?action=update">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($alumno['id']); ?>">
                
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($alumno['nombre']); ?>" required placeholder="Ingresa el nombre del alumno">
                </div>
                
                <div class="form-group">
                    <label for="nocontrol">No. Control:</label>
                    <input type="text" id="nocontrol" name="nocontrol" value="<?php echo htmlspecialchars($alumno['nocontrol']); ?>" required placeholder="Ingresa el número de control">
                </div>
                
                <div class="botones">
                    <button type="submit" name="actualizar">Actualizar</button>
                    <a href="index.php" class="btn-cancelar">Cancelar</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
