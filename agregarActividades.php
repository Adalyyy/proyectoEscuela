<?php
  session_start();
  if(!isset($_SESSION['usuario_sesion'])){   
    header("location: index.php");
  }
  
  $actividades = $_SESSION['old'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./public/css/fondo.css">
  <link rel="stylesheet" href="./public/css/main.css">
  <script src="./public/js/b5.js"></script>
  <title>A C T I V I D A D E S</title>
</head>
<body>
  <?php 
    require_once './components/navbar.php';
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
          <form  class="container mt-5 border shadow p-4 login-card" style="max-width: 400px;" action="./app/controller/agregarControllerActividades.php" method="POST">

            <h1 class="text-success text-center mb-4 display-6"  >Añadir Actividad </h1>
            <hr class = "text-primary"> 

            <label for="nombre">Nombre de la actividad</label>
            <input name= "nombre" class= "form-control mb-3" type="text" placeholder="Ingrese el nombre de la actividad" value =  "<?=($actividades['nombre'] ?? '') ?>">

            <label for="semanas">Semanas</label>
            <input name= "semanas" class= "form-control mb-3" type="number" placeholder="Ingrese las semanas de duración" value =  "<?=($actividades['semanas'] ?? '') ?>">

            <label for="creditos">Creditos</label>
            <input name= "creditos" class= "form-control mb-3" type="text" placeholder="Ingrese los creditos" value =  "<?=($actividades['creditos'] ?? '') ?>">
            
    
            <button type = "submit" class="btn btn-outline-success w-100 mb-3" >Agregar Actividad</button>
            <a href="./actividades.php" class = "btn btn-outline-danger w-100 mb-3" >Cancelar</a>

        </form>
        <?php unset($_SESSION['old'], $_SESSION['datos']); ?>
      </div>
    </div>
  </div>
  <?php 
    require_once './components/footer.php';
  ?>
</body>
</html>