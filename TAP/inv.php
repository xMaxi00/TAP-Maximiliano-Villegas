<?php
include("conexion.php");
//Entradas
if (isset($_POST["registro"])) {
    if (
        strlen($_POST["responsable"]) >= 1 &&
        strlen($_POST["nombre"]) >= 1 &&
        strlen($_POST["tipo"]) >= 1 &&
        strlen($_POST["cant"]) >= 1 &&
        strlen($_POST["precio"]) >= 1
    ) {
        $resp =trim($_POST["responsable"]);
        $name = trim($_POST["nombre"]);
        $descripcion = trim($_POST["tipo"]);
        $cantidad = trim($_POST["cant"]);
        $precio = trim($_POST["precio"]);

        $consulta = "INSERT INTO productos (Responsable, Nombre, Descripcion, Cantidad, Precio) 
                     VALUES ('$resp', '$name', '$descripcion', '$cantidad', '$precio')";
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

//Mermas
if (isset($_POST["guardar"])) {
    if (
        strlen($_POST["responsable"]) >= 1 &&
        strlen($_POST["producto"]) >= 1 &&
        strlen($_POST["tipo"]) >= 1 &&
        strlen($_POST["cantidad"]) >= 1 &&
        strlen($_POST["observaciones"]) >= 1
    ) {
        $respon =trim($_POST["responsable"]);
        $prod =trim($_POST["producto"]);
        $desc =trim($_POST["tipo"]);
        $cantidad = trim($_POST["cantidad"]);
        $observ = trim($_POST["observaciones"]);

        $consulta1 = "INSERT INTO mermas (Responsable, Producto, Descripcion, Cantidad, Observaciones) 
                     VALUES ('$respon','$prod','$desc', '$cantidad', '$observ')";
        $resultado = mysqli_query($conn, $consulta1);

        if ($resultado) {
            echo '<h3 class="ok">¡Registrado correctamente!</h3>';
        } else {
            echo '<h3 class="bad">Error al registrar</h3>';
        }
    } else {
        echo '<h3 class="bad">Llena todos los campos</h3>';
    }
    //Modifica cantidad en el inventario
    $sqlUpdate = "UPDATE productos SET Cantidad = Cantidad - $cantidad WHERE Nombre = '$prod' and Descripcion= '$desc'";
    mysqli_query($conn, $sqlUpdate);
}
?>