<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumnos</title>
</head>
<body>
    <h1>Alumnos</h1>
    <a href="create.php">Agregar Alumno</a>
    <table>
       <thead>
         <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>No Control</th>
            <th>Acciones</th>
        </tr>
       </thead>
       <tbody>
        <?php
        include "conexion.php";
        $sql = "SELECT * FROM alumnos";
        $result = mysqli_query($conexion, $sql);
        // echo "<pre>";
        //     print_r(mysqli_fetch_all($result, MYSQLI_ASSOC));
        // echo "</pre>";
        while($alumno = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$alumno['id']."</td>
                    <td>".$alumno['nombre']."</td>
                    <td>".$alumno['nocontrol']."</td>
                    <td>
                        <a href=''>Editar</a>
                        <a href=''>Eliminar</a>
                    </td>
                </tr>";
        }
        ?>
       </tbody>
    </table>
</body>
</html>