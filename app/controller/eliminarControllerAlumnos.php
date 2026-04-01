<?php
session_start();
if(!isset($_SESSION['usuario_sesion'])){
  header("location: ../../login.php");
}

require_once'../config/conexion.php';
if($_SERVER['REQUEST_METHOD'] == "GET"){
    if (isset($_GET['id']) && !empty ($_GET['id'])){
        $eliminacion=$conexion->prepare("DELETE FROM t_alumno WHERE id_alumno =:id_alumno");
        $eliminacion->bindParam(":id_alumno",  $_GET['id']);
        $eliminacion->execute();

        header("location:../../index.php");

    }else{
        echo "URL no valida";
        header("location:../../index.php");
    }
}else{
    echo "Metodo no valido";
}
?>
