<?php
session_start();
if(!isset($_SESSION['usuario_sesion'])){
  header("location: ../../login.php");
}

require_once '../config/conexion.php';

if($_SERVER['REQUEST_METHOD'] == "GET"){
    if (isset($_GET['id']) && !empty($_GET['id'])){

        if ($_GET['id'] == $_SESSION['usuario_sesion']['id_usuario']) {
           echo "No puedes eliminar tu propio usuario"; 
            header("location: ../../usuarios.php"); 
        } else {
            $eliminacion = $conexion->prepare("DELETE FROM t_usuario WHERE id_usuario = :id_usuario");
            $eliminacion->bindParam(":id_usuario", $_GET['id']);
            $eliminacion->execute();

            header("location: ../../usuarios.php");
        }

    } else {
        echo "URL no valida";
        header("location: ../../index.php");
    }
} else {
    echo "Metodo no valido";
}
?>
