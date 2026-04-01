<?php
    session_start();
    if(isset($_SESSION['usuario_sesion'])){
        header("location: index.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./public/css/main.css">
    <link rel="stylesheet" href="./public/css/fondo.css">
    <script src="./public/js/main.js"></script>
    <title>Sesion</title>
</head>
<body>
    <?php
    require_once "./components/navbar.php"
    ?>
    <form class="container mt-5 border shadow p-4 login-card" style="max-width: 400px;" method="POST" action= "./app/controller/logincontroller.php">
        <h4 class="text-center mb-4 display-6 text-danger">Inicio de sesión</h4>

        <!-- container para la foto -->
        <div class="container">
            <div class="row justify-content-center">         
                <div class="col-4">
                 <img src="./public/img/sesion.jpg" alt="Imagen de Bienvenida" class="img-fluid rounded-circle  mx-auto">
                </div>
            </div>
        </div>

        
            <label>Usuario:</label>
            <input 
            class="form-control mb-3" 
            type="text" 
            name="usuario" 
            value="" 
            placeholder="Nombre de usuario">

            <label>Password</label>
            <input 
            class="form-control mb-3" 
            type="password" 
            name="password" 
            value="" 
            placeholder="Ingrese su contraseña">
                    
            <button 
            class="btn btn-outline-success w-100 mb-3" 
            type="submit" 
            name="login">
            Iniciar Sesión
            </button>

            <a href="registro.php" 
            class="btn btn-outline-danger w-100 mb-3">
            <i class="fa-solid fa-door-open me-2">
            </i>Registrar</a>
        </div>   
    </form>
    <?php
    require_once "./components/footer.php"
    ?>
</body>
</html>
