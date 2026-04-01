<?php

    /* require_once '../config/conexion.php';
    session_start();
    if(!isset($_SESSION['usuario_sesion'])){
        header("location: ../../login.php");
    }


    if($_SERVER['REQUEST_METHOD']=="POST"){
        if(!empty($_POST['nombre']) && !empty($_POST['unidades']) && !empty($_POST['creditos'])) {

            $insercion = $conexion ->prepare(" INSERT INTO t_materia (nombre,unidades,creditos) VALUES (:nombre, :unidades, :creditos) "); 
            $insercion->bindParam(":nombre", $_POST['nombre'] ); 
            $insercion->bindParam(":unidades", $_POST['unidades'] ); 
            $insercion->bindParam(":creditos", $_POST['creditos'] );
            $insercion->execute(); 
            header("location:../../index.php"); 
        }else{
            echo "Datos no validos"; 
        }

    }else{
        echo "Metodo no valido"; 
    }
 */
?>

<?php
require_once '../config/conexion.php';
require_once '../controller/validacionCampos.php'; 

session_start();
if (!isset($_SESSION['usuario_sesion'])) {
    header("location:../../index.php");
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $errores = validarMateria($_POST);

    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        $_SESSION['old'] = $_POST;
        header("location:../../agregarMateria.php");
    } else {
                $insercion = $conexion ->prepare(" INSERT INTO t_materia (nombre,unidades,creditos) VALUES (:nombre, :unidades, :creditos) "); 
                $insercion->bindParam(":nombre", $_POST['nombre'] ); 
                $insercion->bindParam(":unidades", $_POST['unidades'] ); 
                $insercion->bindParam(":creditos", $_POST['creditos'] );
                $insercion->execute();           

        header("location:../../materias.php");
    }

} else {
    echo "Método no valido";
}
