<?php
/* 
    require_once '../config/conexion.php';
    session_start();
    if(!isset($_SESSION['usuario_sesion'])){
        header("location: ../../login.php");
    }


    if($_SERVER['REQUEST_METHOD']=="POST"){
        if(!empty($_POST['nombre']) && !empty($_POST['semanas']) && !empty($_POST['creditos'])) {

            $insercion = $conexion ->prepare(" INSERT INTO t_actividades (nombre,semanas,creditos) VALUES (:nombre, :semanas, :creditos) "); 
            $insercion->bindParam(":nombre", $_POST['nombre'] ); 
            $insercion->bindParam(":semanas", $_POST['semanas'] ); 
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
    $errores = validarActividad($_POST);

    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        $_SESSION['old'] = $_POST;
        header("location:../../agregarActividades.php");
    } else {
            $insercion = $conexion ->prepare(" INSERT INTO t_actividades (nombre,semanas,creditos) VALUES (:nombre, :semanas, :creditos) "); 
            $insercion->bindParam(":nombre", $_POST['nombre'] ); 
            $insercion->bindParam(":semanas", $_POST['semanas'] ); 
            $insercion->bindParam(":creditos", $_POST['creditos'] );
            $insercion->execute(); 

        header("location:../../actividades.php");
    }

} else {
    echo "Método no valido";
}
