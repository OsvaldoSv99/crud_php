<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Alumnos</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/functions.js"></script>
</head>
<body>
    <div class="container">
        <h1>Gestión de Alumnos</h1>
        <a href="index.php?action=create" class="btn-agregar">+ Agregar Alumno</a>
        
        <?php if (!empty($alumnos)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>No. Control</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $alumno): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($alumno['id']); ?></td>
                            <td><?php echo htmlspecialchars($alumno['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($alumno['nocontrol']); ?></td>
                            <td>
                                <a href="index.php?action=edit&id=<?php echo $alumno['id']; ?>" class="btn-editar">Editar</a>
                                <button class="btn-eliminar" onclick="eliminarAlumno(<?php echo $alumno['id']; ?>)">Eliminar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="vacio">
                <p>No hay alumnos registrados. <a href="index.php?action=create">Agregar uno ahora</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
