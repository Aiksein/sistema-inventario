
<?php

// Pruebas automatizadas del sistema de inventario

function cargarProductos($archivo) {
    if (!file_exists($archivo)) {
        return [];
    }

    $datos = json_decode(file_get_contents($archivo), true);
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

// Crear archivo temporal para las pruebas
$archivo = tempnam(sys_get_temp_dir(), 'inventario_test_');

if ($archivo === false) {
    echo "[ERROR] No se pudo crear el archivo temporal.\n";
    exit(1);
}

$pruebas = 0;
$aprobadas = 0;

function verificar($nombre, $resultado) {
    global $pruebas, $aprobadas;

    $pruebas++;

    if ($resultado) {
        echo "[OK] $nombre\n";
        $aprobadas++;
    } else {
        echo "[ERROR] $nombre\n";
    }
}

// Prueba 1: inventario inicialmente vacío
$productos = cargarProductos($archivo);
verificar("Inventario inicial vacío", $productos === []);

// Prueba 2: guardar un producto
$productos[] = [
    "id" => 1,
    "nombre" => "Producto de prueba",
    "categoria" => "General",
    "stock" => 3,
    "minimo" => 5
];

verificar("Guardar producto", guardarProductos($archivo, $productos));

// Prueba 3: cargar producto guardado
$cargados = cargarProductos($archivo);
verificar("Cargar producto guardado", count($cargados) === 1);

// Prueba 4: detectar stock bajo
$producto = $cargados[0] ?? [];
$bajoStock = isset($producto["stock"], $producto["minimo"])
    && $producto["stock"] <= $producto["minimo"];

verificar("Detectar producto con bajo stock", $bajoStock);

// Prueba 5: actualizar producto
$actualizacionGuardada = false;
$actualizacionCorrecta = false;

if (isset($cargados[0])) {
    $cargados[0]["stock"] = 10;

    $actualizacionGuardada = guardarProductos($archivo, $cargados);

    if ($actualizacionGuardada) {
        $actualizados = cargarProductos($archivo);

        $actualizacionCorrecta = isset($actualizados[0]["stock"])
            && $actualizados[0]["stock"] === 10;
    }
}

verificar("Actualizar stock del producto", $actualizacionCorrecta);

// Prueba 6: eliminar producto
$eliminacionGuardada = guardarProductos($archivo, []);
$final = cargarProductos($archivo);

verificar(
    "Eliminar producto",
    $eliminacionGuardada && $final === []
);

// Resumen
echo "\nResultado: $aprobadas de $pruebas pruebas aprobadas.\n";

unlink($archivo);

if ($aprobadas !== $pruebas) {
    exit(1);
}

echo "Todas las pruebas finalizaron correctamente.\n";
