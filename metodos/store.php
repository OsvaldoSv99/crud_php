 <?php
    if (isset($_POST['guardar'])) {
        $nombre = $_POST['nombre'];
        $nocontrol = $_POST['nocontrol'];
        include "../conexion.php";
        $sql = "INSERT INTO alumnos (nombre, nocontrol) VALUES ('$nombre', '$nocontrol')";
        

        if (mysqli_query($conexion, $sql)) {
            header("Location: ../index.php");
            exit;
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
        }
    }
    ?>