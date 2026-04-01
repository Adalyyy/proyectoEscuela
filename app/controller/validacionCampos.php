<?php

// Validar datos del alumno
function validarAlumno($datos) {
    $errores = [];

    // Validar nombre
    if (empty($datos['nombre'])) {
        $errores[] = "El nombre es obligatorio.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $datos['nombre'])) {
        $errores[] = "El nombre solo debe contener letras.";
    }

    // Validar apellido
    if (empty($datos['apellido'])) {
        $errores[] = "El apellido es obligatorio.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $datos['apellido'])) {
        $errores[] = "El apellido solo debe contener letras.";
    }

    // Validar carrera
    if (empty($datos['carrera'])) {
        $errores[] = "La carrera es obligatoria.";
    }

    // Validar semestre
    if (!isset($datos['semestre']) || !is_numeric($datos['semestre']) || $datos['semestre'] <= 0) {
        $errores[] = "El semestre debe ser un número positivo.";
    }

    return $errores;
}

// Validar datos de la materia
function validarMateria($datos) {
    $errores = [];

    // Validar nombre de la materia
    if (empty($datos['nombre'])) {
        $errores[] = "El nombre de la materia es obligatorio.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $datos['nombre'])) {
        $errores[] = "El nombre de la materia solo debe contener letras.";
    }

    // Validar unidades
    if (!isset($datos['unidades']) || !is_numeric($datos['unidades']) || $datos['unidades'] <= 0) {
        $errores[] = "Las unidades deben ser un número positivo.";
    }

    // Validar créditos
    if (!isset($datos['creditos']) || !is_numeric($datos['creditos']) || $datos['creditos'] <= 0) {
        $errores[] = "Los créditos deben ser un número positivo.";
    }

    return $errores;
}

// Validar datos de la actividad
function validarActividad($datos) {
    $errores = [];

    // Validar nombre de la actividad
    if (empty($datos['nombre'])) {
        $errores[] = "El nombre de la actividad es obligatorio.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $datos['nombre'])) {
        $errores[] = "El nombre de la actividad solo debe contener letras.";
    }

    // Validar créditos
    if (!isset($datos['creditos']) || !is_numeric($datos['creditos']) || $datos['creditos'] <= 0) {
        $errores[] = "Los créditos deben ser un número positivo.";
    }

    // Validar semanas
    if (!isset($datos['semanas']) || !is_numeric($datos['semanas']) || $datos['semanas'] <= 0) {
        $errores[] = "Las semanas deben ser un número positivo.";
    }

    return $errores;

}

function ValidarUsuario($datos){
    $errores = [];

    if (empty($datos['nombre'])) {
        $errores[] = "El nombre del usuario es obligatorio.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $datos['nombre'])) {
        $errores[] = "El nombre del usuario solo debe contener letras.";
    }


    if (empty($datos['apellido'])) {
        $errores[] = "El apellido es obligatorio.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $datos['apellido'])) {
        $errores[] = "El apellido solo debe contener letras.";
    }

    if (!isset($datos['usuario']) || trim($datos['usuario']) === '') {
        $errores[] = "El usuario es obligatorio.";
    } elseif (tieneEspacios($datos['usuario'])) {
        $errores[] = "El usuario no debe contener espacios.";
    }


    return $errores;

}
?>