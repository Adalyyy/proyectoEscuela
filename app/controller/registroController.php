<?php
session_start();

require_once '../config/conexion.php';  
require_once './validacionController.php'; 

function validar_sesion() {  
    if (isset($_SESSION['usuario_sesion'])) {      
        header("location: ../../index.php");
        
    }
}   

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    validar_sesion();

    $errores = validarCampos($_POST); 

    
    $_SESSION['registro_datos'] = $_POST;
    $_SESSION['registro_errores'] = $errores;

    if (empty($errores)) {
        $password_cifrado = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $insercion = $conexion->prepare("INSERT INTO t_usuario (nombre, apellido, password, usuario) VALUES (:nombre, :apellido, :password, :usuario)");
        $insercion->bindParam(":usuario", $_POST['usuario']);
        $insercion->bindParam(":password", $password_cifrado);
        $insercion->bindParam(":nombre", $_POST['nombre']);
        $insercion->bindParam(":apellido", $_POST['apellido']);
        $resultado = $insercion->execute();

        if ($resultado) {
           
            unset($_SESSION['registro_datos']);
            unset($_SESSION['registro_errores']);
            header("location: ../../login.php");
        } else {
            echo "Registro erróneo!";
        }
    } else {
        header("location: ../../registro.php");
        
    }
} else {
    echo "No tienes acceso a esta ruta";
}
