<?php
    
    session_start();
    if(isset($_SESSION['usuario_sesion'])){
       
        header("location: index.php");
    }

    $datos = $_SESSION['registro_datos'] ?? [];
    $errores = $_SESSION['registro_errores'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./public/css/main.css">
    <link rel="stylesheet" href="./public/css/fondo.css">
    <script src="./public/js/main.js"></script>
    <title>Registro</title>
</head>
<body>
    <?php
    require_once "./components/navbar.php"
    ?>
    <form class="container mt-3" method="POST" action="./app/controller/registroController.php">

        <div class="container mt-5 border shadow p-4 registro-card" style="max-width: 400px;">
            <h4 class="text-center mb-4 display-6 text-success">Registro</h4>

                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errores as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

            
                <label>Nombre:</label>
                <input 
                class="form-control mb-3" 
                type="text" 
                name="nombre" 
                id="nombre" 
                value =  "<?=($datos['nombre'] ?? '') ?>"
                placeholder="Ingrese su nombre">
            
                
                <label>Apellidos:</label>
                <input 
                class="form-control mb-3" 
                type="text" 
                name="apellido" 
                id="apellido" 
                value =  "<?=($datos['apellido'] ?? '') ?>"
                placeholder="Ingrese sus apellidos">  
                
                <label>Usuario:</label>
                <input 
                class="form-control mb-3" 
                type="text" 
                name="usuario" 
                id="usuario" 
                value =  "<?=($datos['usuario'] ?? '') ?>"
                placeholder="Ingrese su usuario">         
                
                <label>Password</label>
                <input 
                class="form-control mb-3" 
                type="password" 
                name="password" 
                id="password" 
                value =  "<?=($datos['password'] ?? '') ?>"
                placeholder="Ingrese como minimo 8 caracteres">
                
                <!-- <label class="mb-3">Rol:</label>
                <select name="rol" id="rol" class="mb-3">
                    <option  value="1">Usuario</option>
                    <option value="2">Administrador</option>
                </select> -->
                
                <button
                    class="btn btn-outline-success w-100 mb-3" 
                    type="submit" 
                    name="registro">
                    Registrarse
                </button>
                
            <a href="login.php" 
                class="btn btn-outline-danger w-100 mb-3">
                <i class="fa-solid fa-door-open me-2">
            </i>Iniciar de sesion</a>        
            
        </div>   
    </form>   
   <?php
    require_once "./components/footer.php";

    unset($_SESSION['registro_errores'], $_SESSION['registro_datos']);
?>

</body>
</html>
    