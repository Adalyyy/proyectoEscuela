<?php

function validarCampos($datos) {
    $errores = [];

  
    if (!isset($datos['nombre']) || trim($datos['nombre']) === '') {
        $errores[] = "El nombre es obligatorio.";
    } elseif (!esTextoValido($datos['nombre'])) {
        $errores[] = "El nombre solo puede contener letras.";
    }


    if (!isset($datos['apellido']) || trim($datos['apellido']) === '') {
        $errores[] = "El apellido es obligatorio.";
    } elseif (!esTextoValido($datos['apellido'])) {
        $errores[] = "El apellido solo puede contener letras.";
    }

    if (!isset($datos['usuario']) || trim($datos['usuario']) === '') {
        $errores[] = "El usuario es obligatorio.";
    } elseif (tieneEspacios($datos['usuario'])) {
        $errores[] = "El usuario no debe contener espacios.";
    }

    if (!isset($datos['password']) || trim($datos['password']) === '') {
        $errores[] = "La contraseña es obligatoria.";
    } elseif (!esPasswordSegura($datos['password'])) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.";
    }

    return $errores;
}


function esTextoValido($cadena) {
    return preg_match('/^[a-zA-ZÁÉÍÓÚáéíóúñÑ\s]+$/u', $cadena);
}


function tieneEspacios($cadena) {
    return preg_match('/\s/', $cadena);
}


function esPasswordSegura($clave) {
    $longitudMinima = strlen($clave) >= 8;
    $tieneMayus     = preg_match('/[A-Z]/', $clave);
    $tieneMinus     = preg_match('/[a-z]/', $clave);
    $tieneNumero    = preg_match('/\d/', $clave);
    $tieneEspecial  = preg_match('/[\W_]/', $clave);

    return $longitudMinima && $tieneMayus && $tieneMinus && $tieneNumero && $tieneEspecial;
}
?>
