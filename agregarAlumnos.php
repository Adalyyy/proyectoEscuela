<?php
  session_start();
  if(!isset($_SESSION['usuario_sesion'])){   
    header("location: index.php");
  }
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
  /*   require_once './app/controller/validacionAlumnos.php'; */
  ?>
  

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
          <?php if(isset($_SESSION['errores'])): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach($_SESSION['errores'] as $error): ?>
                <li><?= $error ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php unset($_SESSION['errores']); ?>
        <?php endif; ?>
          <form  class="container mt-5 border shadow p-4 login-card" style="max-width: 400px;" action="./app/controller/agregarControllerAlumnos.php" method="POST">

            <h1 class="text-success text-center mb-4 display-6"  >Añadir Alumno </h1>
            <hr class = "text-primary"> 

            <label for="nombre">Nombre del alumno:</label>
            <input name= "nombre" class= "form-control mb-3" type="text" placeholder="Ingrese el nombre del alumno">

            <label for="apellido">Apellido del alumno:</label>
            <input name= "apellido" class= "form-control mb-3" type="text" placeholder="Ingrese el apellido del alumno">

            <label for="carrera">Carrera:</label>
            <input name= "carrera" class= "form-control mb-3" type="text" placeholder="Nombre de carrera">

            <label for="semestre">Semestre:</label>
            <input name= "semestre" class= "form-control mb-3" type="number" placeholder="No de semestre">
            
    
            <button type = "submit" class="btn btn-outline-success w-100 mb-3" >Añadir Alumno</button>
            <a href="./alumnos.php" class = "btn btn-outline-danger w-100 mb-3" >Cancelar</a>      
          </form>
         <?php unset($_SESSION['old']); ?>
      </div>
    </div>
  </div>
  <?php 
    require_once './components/footer.php';
  ?>
</body>
</html>