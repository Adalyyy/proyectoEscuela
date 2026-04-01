<?php
/* 
    require_once '../config/conexion.php';
    session_start();
    if(!isset($_SESSION['usuario_sesion'])){
        header("location:../../index.php");
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if (!empty($_POST['id_materia']) && !empty($_POST['nombre']) && !empty ($_POST['unidades']) && !empty ($_POST['creditos'])){
            $insercion = $conexion->prepare("UPDATE t_materia SET nombre= :nombre, unidades = :unidades, creditos= :creditos WHERE id_materia = :id_materia");
            $insercion->bindParam(":nombre", $_POST['nombre']);
            $insercion->bindParam(":unidades", $_POST['unidades']);
            $insercion->bindParam(":creditos", $_POST['creditos']);
            $insercion->bindParam(":id_materia", $_POST['id_materia']);
            $insercion->execute();
            header("location:../../materias.php");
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
    $errores = validarMateria($_POST);

    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        $_SESSION['old'] = $_POST;
        header("location:../../actualizarMateria.php?id=" . $_POST['id_materia']);
        exit;
    } else {
            $insercion = $conexion->prepare("UPDATE t_materia SET nombre= :nombre, unidades = :unidades, creditos= :creditos  WHERE id_materia = :id_materia");
            $insercion->bindParam(":nombre", $_POST['nombre']);
            $insercion->bindParam(":unidades", $_POST['unidades']);
            $insercion->bindParam(":creditos", $_POST['creditos']);
            $insercion->bindParam(":id_materia", $_POST['id_materia']); 
            $insercion->execute();
            header("location:../../materias.php");
        exit;
    }
} else {
    echo "Método no válido";
}
