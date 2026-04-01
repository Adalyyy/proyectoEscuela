<?php
 session_start();
if (!isset($_SESSION['usuario_sesion'])) {   
  header("location: index.php");
}

require_once './app/config/conexion.php'; 

/* Historial */
$consulta = $conexion->prepare("SELECT * FROM historial_usuario"); 
$consulta->execute(); 
$usuario = $consulta->fetchAll(PDO::FETCH_ASSOC); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./public/css/fondo.css">
  <link rel="stylesheet" href="./public/css/main.css">
  <script src="./public/js/b5.js"></script>
  <title>H I S T O R I A L</title>
</head>
<body>

  <?php require_once './components/navbar.php'; ?>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <a href="./index.php" class="btn btn-success mb-3">Volver</a>

        <div class="border shadow p-4 bg-light">
          <table class="table text-center">
            <thead>
              <tr>
                <th>ID historal</th>
                <th>ID</th>
                <th>Anterior Nombre</th>
                <th>Anterior Apellido</th>
                <th>Anterior Usuario</th>
                <th>Fecha de Modificacion </th>
                
              </tr>
            </thead>
            <tbody>
              <?php foreach($usuario as $persona): ?>
              <tr>
                <td><?= $persona['id_historial'] ?></td>
                <td><?= $persona['id_usuario'] ?></td>
                <td><?= $persona['nombre_anterior'] ?></td>
                <td><?= $persona['apellido_anterior'] ?></td>
                <td><?= $persona['usuario_anterior'] ?></td>
                <td><?= $persona['fecha_modificacion'] ?></td>
                
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>

  <?php 
  require_once './components/footer.php'; 
  ?>

</body>
</html>
