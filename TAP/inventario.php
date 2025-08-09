<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inventario</title>
    <link rel="stylesheet" href="inventario.css">
    <style>
    #contenedor-tabla {
      display: none; /* Oculto por defecto */
      margin-top: 20px;
    }
  </style>
</head>
<body>
    <div class="container">
        <h1 class="titulo">INVENTARIO</h1>

        <form method="post">
        <h1>Registro de Entrada</h1>
            <select id="responsable" name="responsable" required>
                <option value="Maximiliano">Maximiliano</option>
                <option value="Antonio">Antonio</option>
                <option value="Gabriel">Gabriel</option>
            </select>
            <input type="text" class="form-control" name="nombre" placeholder="Producto" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="El nombre ingresado tiene caracteres inválidos, por favor ingrese solo letras" maxlength="100">
            <select id="tipo" name="tipo" required>
                <option value="Plastico">Plastico</option>
                <option value="Metal">Metal</option>
                <option value="Acetato">Acetato</option>
                <option value="Tr90">Tr90</option>
                <option value="Miraflex">Miraflex</option>
            <input type="text" class="form-control" name="cant" placeholder="Cantidad" pattern="[0-9]+" title="Por favor, ingrese solo números">
            <input type="text" class="form-control" name="precio" placeholder="Precio" pattern="[0-9]+" title="Por favor, ingrese solo números">
            <input type="submit" name="registro" class="reg" value="Registrar">
            <button type="button" id="mostrar2" name="mostrar2">Mostrar inventario</button>
        </form>

        <?php include("inv.php"); ?>

        <div class="contenedor-tabla" id="contenedor-tabla">
            <table class="tabla">
                <tr>
                    <th>ID</th>
                    <th>Responsable</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Fecha</th>
                </tr>
                <?php
                $sql = "select * from productos;";
                $result=mysqli_query($conn, $sql);
                    while($mostrar=mysqli_fetch_array(result: $result)) {

                ?>

                <tr>
                    <td><?php echo $mostrar["ProductoID"]?></td>
                    <td><?php echo $mostrar["Responsable"]?></td>
                    <td><?php echo $mostrar['Nombre']?></td>
                    <td><?php echo $mostrar['Descripcion']?></td>
                    <td><?php echo $mostrar['Cantidad']?></td>
                    <td><?php echo $mostrar['Precio']?></td>
                    <td><?php echo $mostrar['FechaIngreso']?></td>
                </tr>
                <?php
                    }
                    ?>
            </table>
        </div>
    </div>
    <div class="container1">
        
        <form method="post">
        <h1>Registro de Merma</h1>
            <select id="responsable" name="responsable" required>
                <option value="Maximiliano">Maximiliano</option>
                <option value="Antonio">Antonio</option>
                <option value="Gabriel">Gabriel</option>
            </select>
            <input type="text" class="form-control" name="producto" placeholder="Producto" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="El nombre ingresado tiene caracteres inválidos, por favor ingrese solo letras" maxlength="100">
            <select id="tipo" name="tipo" required>
                <option value="Plastico">Plastico</option>
                <option value="Metal">Metal</option>
                <option value="Acetato">Acetato</option>
                <option value="Tr90">Tr90</option>
                <option value="Miraflex">Miraflex</option>
            <input type="text" class="form-control" name="cantidad" placeholder="Cantidad" pattern="[0-9]+" title="Por favor, ingrese solo números">
            <input type="text" class="form-control" name="observaciones" placeholder="Observaciones">
            <button type="submit" id="guardar" name="guardar">Guardar</button>
        </form>
    </div>

    <a href="index.php" class="boton-volver">Volver</a>
<!-- JavaScript para mostrar tablas -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
      const btn = document.getElementById("mostrar2");
      const formulario = document.getElementById("contenedor-tabla");

      btn.addEventListener("click", function () {
        formulario.style.display = formulario.style.display === "none" ? "block" : "none";
      });
    });
  </script>
</body>
</html>