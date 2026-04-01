<?php
  
  session_start();

  if(!isset($_SESSION['usuario_sesion'])){
    
    header("login: index.php");
  }
  require_once './app/config/conexion.php'; 
  $consulta= $conexion ->prepare("SELECT * FROM t_actividades WHERE id_actividad = :id_actividad"); 
  $consulta-> bindParam(":id_actividad",$_GET['id'] ); 
  $consulta -> execute(); 
  $actividades = $consulta->fetch(PDO::FETCH_ASSOC);
  if (!$actividades) {
    echo "Error: Persona no encontrada.";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./public/css/main.css">
  <link rel="stylesheet" href="./public/css/fondo.css">
  <script src="./public/js/b5.js"></script>
  <title>E D I T A R</title>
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


          <form  class="container mt-5 border shadow p-4 login-card" style="max-width: 400px;" action="./app/controller/actualizarControllerActividad.php" method="POST">

            <h1 class="text-success text-center mb-4 display-6"  >Editar Actividad </h1>
            <hr class = "text-primary"> 

            <input name="id_actividad" type="hidden" value="<?= $actividades['id_actividad'] ?>" >

            <label for="nombre">Nombre de la actividad</label>
            <input name= "nombre" class= "form-control mb-3" type="text" value="<?= $actividades['nombre'] ?>" >

            <label for="semanas">Semanas</label>
            <input name= "semanas" class= "form-control mb-3" type="number" value="<?= $actividades['semanas'] ?>" >

            <label for="creditos">Creditos</label>
            <input name= "creditos" class= "form-control mb-3" type="text" value="<?= $actividades['creditos'] ?>" >
            
            
    
            <button type = "submit" class="btn btn-outline-success w-100 mb-3" >Editar Actividad</button>
            <a href="./actividades.php" class = "btn btn-outline-danger w-100 mb-3" >Cancelar</a>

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