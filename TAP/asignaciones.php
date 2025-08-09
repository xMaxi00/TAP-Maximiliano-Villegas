<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignaciones</title>
    <link rel="stylesheet" href="asignaciones.css">
</head>
<body>
    <div class="container">
        <h1 class="titulo">ASIGNACIONES</h1>
        <form method="post">
            <h1>Asignar Nueva Tarea</h1><br><br>
            <?php include("conexion.php"); 
         
          
if (isset($_POST["registro"])) {
    if (
        strlen($_POST["nombre"]) >= 1 &&
        strlen($_POST["tarea"]) >= 1 &&
        strlen($_POST["fechafin"]) >= 1 &&
        strlen($_POST["estado"]) >= 1
    ) {
        $name = trim($_POST["nombre"]);
        $tarea = trim($_POST["tarea"]);
        $fechafin = trim($_POST["fechafin"]);
        $estado = trim($_POST["estado"]);

        $consulta = "INSERT INTO tareas (Nombre_Trabajador, Descripcion_Tarea, FechaFin, Estado) 
                     VALUES ('$name', '$tarea', '$fechafin', '$estado')";
        $resultado = mysqli_query($conn, $consulta);

        if ($resultado) {
            echo '<h3 class="ok">¡Registrado correctamente!</h3>';
        } else {
            echo '<h3 class="bad">Error al registrar</h3>';
        }
    } else {
        echo '<h3 class="bad">Llena todos los campos</h3>';
    }
}  
    
    ?>
            <select id="nombre" name="nombre" required>
                <option value="Maximiliano">Maximiliano</option>
                <option value="Antonio">Antonio</option>
                <option value="Gabriel">Gabriel</option>
            </select>
            <input type="text" name="tarea" placeholder="Asignacion o Tarea">
            <input type="date" name="fechafin" placeholder="FechaPlazo">
            <select id="estado" name="estado" required>
                <option value="pendiente">Pendiente</option>
                <option value="en_proceso">En proceso</option>
                <option value="finalizada">Finalizada</option>
                <option value="en_revision">En revisión</option>
            </select>
                   <input type="submit" name="registro" class="reg" value="Registrar Tarea">
        </form>

    </div>
    <a href="index.php" class="boton-volver">Volver</a>
</body>
</html>