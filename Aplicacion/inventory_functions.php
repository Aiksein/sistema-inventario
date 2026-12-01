
<?php

// Funciones compartidas para el sistema de inventario

function cargarProductos($archivo) {
    if (!file_exists($archivo)) {
        return [];
    }

    $contenido = file_get_contents($archivo);

    if ($contenido === false) {
        return [];
    }

    $datos = json_decode($contenido, true);

    return is_array($datos) ? $datos : [];
}

function guardarProductos($archivo, $productos) {
    $json = json_encode(
        $productos,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    if ($json === false) {
        return false;
    }

    return file_put_contents($archivo, $json, LOCK_EX) !== false;
}
