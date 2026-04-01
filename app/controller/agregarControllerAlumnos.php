<?php

 /*    require_once '../config/conexion.php';
    
    session_start();
    if(!isset($_SESSION['usuario_sesion'])){
        header("location: ../../login.php");
    }


    if($_SERVER['REQUEST_METHOD']=="POST"){
        if (empty($errores)){

            if(!empty($_POST['nombre']) && !empty($_POST['apellido']) && !empty($_POST['semestre']) && !empty($_POST['carrera'])) {

                $insercion = $conexion ->prepare(" INSERT INTO t_alumno(nombre,apellido,carrera,semestre) VALUES (:nombre, :apellido, :carrera, :semestre) "); 
                $insercion->bindParam(":nombre", $_POST['nombre'] ); 
                $insercion->bindParam(":apellido", $_POST['apellido'] ); 
                $insercion->bindParam(":carrera", $_POST['carrera'] );
                $insercion->bindParam(":semestre", $_POST['semestre'] );
                $insercion->execute(); 
                header("location:../../index.php"); 
            }else{
                echo "Datos no validos"; 
            
            }

        }else{
            echo "Debes llenar los campos";
            foreach ($errores as $error) {
                echo "<h3> $error</h3>";
            }

        }

    }else{
        echo "Metodo no valido"; 
    } */

?>

<?php
require_once '../config/conexion.php';
require_once '../controller/validacionCampos.php'; 

session_start();
if (!isset($_SESSION['usuario_sesion'])) {
    header("location:../../index.php");
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $errores = validarAlumno($_POST);

    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        $_SESSION['old'] = $_POST;
        header("location:../../agregarAlumnos.php");
    } else {
                $insercion = $conexion ->prepare(" INSERT INTO t_alumno(nombre,apellido,carrera,semestre) VALUES (:nombre, :apellido, :carrera, :semestre) "); 
                $insercion->bindParam(":nombre", $_POST['nombre'] ); 
                $insercion->bindParam(":apellido", $_POST['apellido'] ); 
                $insercion->bindParam(":carrera", $_POST['carrera'] );
                $insercion->bindParam(":semestre", $_POST['semestre'] );
                $insercion->execute(); 
           

        header("location:../../alumnos.php");
    }

} else {
    echo "Método no valido";
}
