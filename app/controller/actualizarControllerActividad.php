<?php

    /* require_once '../config/conexion.php';
    session_start();
    if(!isset($_SESSION['usuario_sesion'])){
        header("location:../../index.php");
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if (!empty($_POST['id_actividad']) && !empty($_POST['nombre']) && !empty ($_POST['semanas']) && !empty ($_POST['creditos'])){
            $insercion = $conexion->prepare("UPDATE t_actividades SET nombre= :nombre, semanas = :semanas, creditos= :creditos WHERE id_actividad = :id_actividad");
            $insercion->bindParam(":nombre", $_POST['nombre']);
            $insercion->bindParam(":semanas", $_POST['semanas']);
            $insercion->bindParam(":creditos", $_POST['creditos']);
            $insercion->bindParam(":id_actividad", $_POST['id_actividad']);
            $insercion->execute();
            header("location:../../index.php");
        } else {
            echo "URL no valida";
        }
    } else {
        echo "Método no valido";
    }
 */
?>

<?php
require_once '../config/conexion.php';
require_once '../controller/validacionCampos.php'; 

session_start();
if (!isset($_SESSION['usuario_sesion'])) {
    header("location:../../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $errores = validarActividad($_POST);

    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        $_SESSION['old'] = $_POST;
        header("location:../../actualizarActividades.php?id=" . $_POST['id_actividad']);
        exit;
    } else {
            $insercion = $conexion->prepare("UPDATE t_actividades  SET nombre= :nombre, semanas = :semanas, creditos= :creditos WHERE id_actividad = :id_actividad");
            $insercion->bindParam(":nombre", $_POST['nombre']);
            $insercion->bindParam(":semanas", $_POST['semanas']);
            $insercion->bindParam(":creditos", $_POST['creditos']);
            $insercion->bindParam(":id_actividad", $_POST['id_actividad']);
            $insercion->execute();
        header("location:../../actividades.php");
        exit;
    }
} else {
    echo "Método no válido";
}