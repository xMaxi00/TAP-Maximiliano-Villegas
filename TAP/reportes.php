<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Document</title>
  <link rel="stylesheet" href="reportes.css" />
  <style>
    #formulario {
      display: none; /* Oculto por defecto */
      margin-top: 20px;
    }
  </style>
   <style>
    #formulario1 {
      display: none; /* Oculto por defecto */
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="titulo">REPORTES</h1>
  </div>

  <button id="mostrarBtn" name="mostrar">Listado de Tareas</button>
  <button id="mostrarBtn1" name="mostrar1">Registro de Actividades</button>

  <?php include("conexion.php"); ?>

  <div id="formulario" class="formulario">
    <table class="tabla">
      <tr>
        <th>Trabajador</th>
        <th>Descripcion de Tarea</th>
        <th>Fecha de Inicio</th>
        <th>Fecha de Fin</th>
        <th>Estado</th>
      </tr>

      <?php
      $sql = "SELECT * FROM tareas;";
      $result = mysqli_query($conn, $sql);
      while ($mostrar = mysqli_fetch_array($result)) {
        ?>
        <tr>
          <td><?php echo $mostrar["Nombre_Trabajador"]; ?></td>
          <td><?php echo $mostrar["Descripcion_Tarea"]; ?></td>
          <td><?php echo $mostrar["FechaInicio"]; ?></td>
          <td><?php echo $mostrar["FechaFin"]; ?></td>
          <td><?php echo $mostrar["Estado"]; ?></td>
        </tr>
      <?php } ?>
    </table>
  </div>

 

  <div id="formulario1" name="formulario1">
    <table class="tabla2">
      <tr>
        <th>Numero</th>
        <th>BaseAfectada</th>
        <th>Accion</th>
        <th>Fecha</th>
        <th>Responsable</th>
      </tr>

      <?php
      $sql1 = "SELECT * FROM registros;";
      $result = mysqli_query($conn, $sql1);
      while ($mostrar = mysqli_fetch_array($result)) {
        ?>
        <tr>
          <td><?php echo $mostrar["LogID"]; ?></td>
          <td><?php echo $mostrar["TablaAfectada"]; ?></td>
          <td><?php echo $mostrar["Accion"]; ?></td>
          <td><?php echo $mostrar["Fecha"]; ?></td>
          <td><?php echo $mostrar["Responsable"]; ?></td>
        </tr>
      <?php } ?>
    </table>

  </div>
    <a href="index.php" class="boton-volver">Volver</a>
  <!-- JavaScript sin inline para cumplir CSP -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const btn = document.getElementById("mostrarBtn");
      const formulario = document.getElementById("formulario");

      btn.addEventListener("click", function () {
        formulario.style.display = formulario.style.display === "none" ? "block" : "none";
      });
    });
  </script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const btn = document.getElementById("mostrarBtn1");
      const formulario = document.getElementById("formulario1");

      btn.addEventListener("click", function () {
        formulario.style.display = formulario.style.display === "none" ? "block" : "none";
      });
    });
  </script>
</body>
</html>