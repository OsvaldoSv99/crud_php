 <?php
    if (isset($_POST['actualizar'])) {
        $nombre = $_POST['nombre'];
        $nocontrol = $_POST['nocontrol'];
        include "../conexion.php";
        $sql = "UPDATE alumnos SET nombre='$nombre', nocontrol='$nocontrol' WHERE nocontrol='$nocontrol'";
    
        if (mysqli_query($conexion, $sql)) {
            header("Location: ../index.php");
            exit;
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
        }
    }
    ?>