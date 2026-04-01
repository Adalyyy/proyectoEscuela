<?php
require_once '../config/conexion.php';
require_once '../controller/validacionCampos.php'; 
session_start();
if(!isset($_SESSION['usuario_sesion'])){
    header("location:../../index.php");
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if (!empty($_POST['id_usuario']) && !empty($_POST['nombre']) && !empty ($_POST['apellido']) && !empty ($_POST['usuario']) && !empty ($_POST['rol'])){

        // Este es para que no edite su usuariop
        if ($_POST['id_usuario'] == $_SESSION['usuario_sesion']['id_usuario']) {
            echo "No puedes editar tu propio usuario desde aquí";
        } else {
            $insercion = $conexion->prepare("UPDATE t_usuario SET nombre= :nombre, apellido = :apellido, usuario= :usuario, rol= :rol WHERE id_usuario = :id_usuario");
            $insercion->bindParam(":nombre", $_POST['nombre']);
            $insercion->bindParam(":apellido", $_POST['apellido']);
            $insercion->bindParam(":usuario", $_POST['usuario']);
            $insercion->bindParam(":id_usuario", $_POST['id_usuario']);
            $insercion->bindParam(":rol", $_POST['rol']);
            $insercion->execute();
            header("location:../../usuarios.php");
        }

    } else {
        echo "URL no valida";
    }
} else {
    echo "Método no valido";
}
?>
