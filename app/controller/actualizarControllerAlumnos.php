<?php

   /*  require_once '../config/conexion.php';
    session_start();
    if(!isset($_SESSION['usuario_sesion'])){
        header("location:../../index.php");
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if (!empty($_POST['id_alumno']) && !empty($_POST['nombre']) && !empty ($_POST['apellido']) && !empty ($_POST['carrera']) && !empty ($_POST['semestre'])){
            $insercion = $conexion->prepare("UPDATE t_alumno SET nombre= :nombre, apellido = :apellido, semestre= :semestre, carrera= :carrera WHERE id_alumno = :id_alumno");
            $insercion->bindParam(":nombre", $_POST['nombre']);
            $insercion->bindParam(":apellido", $_POST['apellido']);
            $insercion->bindParam(":carrera", $_POST['carrera']);
            $insercion->bindParam(":semestre", $_POST['semestre']);
            $insercion->bindParam(":id_alumno", $_POST['id_alumno']);
            $insercion->execute();
            header("location:../../alumnos.php");
        } else {
            echo "URL no valida";
        }
    } else {
        echo "Método no valido";
    } */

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
    $errores = validarAlumno($_POST);

    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        $_SESSION['old'] = $_POST;
        header("location:../../actualizarAlumnos.php?id=" . $_POST['id_alumno']);
        exit;
    } else {
            $insercion = $conexion->prepare("UPDATE t_alumno SET nombre= :nombre, apellido = :apellido, semestre= :semestre, carrera= :carrera WHERE id_alumno = :id_alumno");
            $insercion->bindParam(":nombre", $_POST['nombre']);
            $insercion->bindParam(":apellido", $_POST['apellido']);
            $insercion->bindParam(":carrera", $_POST['carrera']);
            $insercion->bindParam(":semestre", $_POST['semestre']);
            $insercion->bindParam(":id_alumno", $_POST['id_alumno']);
            $insercion->execute();
        header("location:../../alumnos.php");
        exit;
    }
} else {
    echo "Método no válido";
}
