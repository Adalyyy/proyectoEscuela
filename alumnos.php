<?php
  session_start();
  if(!isset($_SESSION['usuario_sesion'])){     
    header("location: index.php");
  } 
  
  require_once './app/config/conexion.php';  
  
  $consulta = $conexion ->prepare ("SELECT * FROM  t_alumno"); 
  $consulta -> execute(); 
  $alumno = $consulta ->fetchAll(PDO::FETCH_ASSOC);  
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./public/css/fondo.css">
  <link rel="stylesheet" href="./public/css/main.css">
  <script src="./public/js/b5.js"></script>
  <title>A l u m n o s</title>
</head>
<body>
  <?php 
    require_once './components/navbar.php';
  ?>

  <div class="container mt-4">
    <div class="row justify-content-center">
      <div class="col-md-6 mb-3 me-3 table-card">
        <div class="border rounded">
          <p class="display-6 text-center">Alumnos</p>
          <a href="./agregarAlumnos.php" class="btn btn-outline-success">Añadir alumno</a>
          <a href="./index.php" class="btn btn-outline-success">Volver</a>
          <table class="table text-center">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Carrera</th>
                <th>Semestre</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($alumno as $persona): ?>
              <tr>
                <td><?= $persona['id_alumno'] ?></td>
                <td><?= $persona['nombre'] ?></td>
                <td><?= $persona['apellido'] ?></td>
                <td><?= $persona['carrera'] ?></td>
                <td><?= $persona['semestre'] ?></td>
                <td>
                  <?php if ($_SESSION['usuario_sesion']['rol'] == 2): ?>
                    <a href="./actualizarAlumnos.php?id=<?= $persona['id_alumno'] ?>" class="btn btn-outline-success">Editar</a>
                    <a href="./app/controller/eliminarControllerAlumnos.php?id=<?= $persona['id_alumno'] ?>" class="btn btn-outline-danger">Eliminar</a>
                  <?php endif; ?>
                    
                </td>
              </tr>
              <?php endforeach ?>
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
