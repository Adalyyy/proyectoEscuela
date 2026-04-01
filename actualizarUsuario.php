<?php
  
  session_start();
  if(!isset($_SESSION['usuario_sesion'])){  
    header("location: index.php");
  }
  require_once './app/config/conexion.php'; 

  $consulta= $conexion ->prepare("SELECT * FROM t_usuario WHERE id_usuario = :id_usuario"); 
  $consulta-> bindParam(":id_usuario",$_GET['id'] ); 
  $consulta -> execute(); 
  $persona = $consulta->fetch(PDO::FETCH_ASSOC);
  if (!$persona) {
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
  <title>Actualizar</title>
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
          <form  class="container mt-5 border shadow p-4 bg-light" style="max-width: 400px;" action="./app/controller/actualizarControllerUsuario.php" method="POST">
            <h1 class="text-danger text-center mb-4 display-6"  >Editar Usuario </h1>
            <hr class = "text-primary"> 

            <input name="id_usuario" type="hidden" value="<?= $persona['id_usuario'] ?>" >

            <label for="nombre">Nombre del Usuario:</label>
            <input name= "nombre" class= "form-control mb-3" type="text" value="<?= $persona['nombre'] ?>" >

            <label for="apellido">Apellido del Usuario:</label>
            <input name= "apellido" class= "form-control mb-3" type="text" value="<?= $persona['apellido'] ?>" >

            <label for="usuario">Usuario:</label>
            <input name= "usuario" class= "form-control mb-3" type="text" value="<?= $persona['usuario'] ?>" >
            
            <label class="mb-3">Rol:</label>
            <select name="rol" id="rol" class="mb-3">
            <option  value="1">Usuario</option>
            <option value="2">Administrador</option></select>    


            <button type = "submit" class="btn btn-danger w-100 mb-3" >Editar Usuario</button>
            <a href="./usuarios.php" class = "btn btn-danger w-100 mb-3" >Cancelar</a>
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