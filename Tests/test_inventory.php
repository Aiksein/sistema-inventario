
<?php

// Pruebas automatizadas del sistema de inventario
// Se utilizan las mismas funciones que ocupa la aplicación real.

require_once __DIR__ . '/../Aplicacion/inventory_functions.php';

// Crear archivo temporal para realizar las pruebas
$archivo = tempnam(sys_get_temp_dir(), 'inventario_test_');

if ($archivo === false) {
    echo "[ERROR] No se pudo crear el archivo temporal.\n";
    exit(1);
}

// Eliminar el archivo inicial para probar un inventario inexistente
unlink($archivo);

$pruebas = 0;
$aprobadas = 0;

// Función para verificar los resultados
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

// PRUEBA 1: Inventario inicialmente vacío
$productos = cargarProductos($archivo);

verificar(
    "Inventario inicial vacío",
    $productos === []
);

// PRUEBA 2: Manejo de archivo JSON inválido
file_put_contents($archivo, '{contenido incorrecto');

$productosInvalidos = cargarProductos($archivo);

verificar(
    "Manejo de archivo JSON inválido",
    $productosInvalidos === []
);

// PRUEBA 3: Guardar un producto
$productos[] = [
    "id" => "producto_test_1",
    "nombre" => "Producto de prueba",
    "categoria" => "General",
    "stock" => 3,
    "minimo" => 5
];

$guardado = guardarProductos($archivo, $productos);

verificar(
    "Guardar producto",
    $guardado
);

// PRUEBA 4: Cargar producto guardado
$cargados = cargarProductos($archivo);

verificar(
    "Cargar producto guardado",
    count($cargados) === 1 &&
    $cargados[0]["nombre"] === "Producto de prueba"
);

// PRUEBA 5: Detectar producto con bajo stock
$producto = $cargados[0] ?? [];

$bajoStock = isset($producto["stock"], $producto["minimo"])
    && $producto["stock"] <= $producto["minimo"];

verificar(
    "Detectar producto con bajo stock",
    $bajoStock
);

// PRUEBA 6: Actualizar stock del producto
$actualizacionCorrecta = false;

if (isset($cargados[0])) {
    $cargados[0]["stock"] = 10;

    if (guardarProductos($archivo, $cargados)) {
        $actualizados = cargarProductos($archivo);

        $actualizacionCorrecta =
            isset($actualizados[0]["stock"]) &&
            $actualizados[0]["stock"] === 10;
    }
}

verificar(
    "Actualizar stock del producto",
    $actualizacionCorrecta
);

// PRUEBA 7: Eliminar producto
$eliminacionGuardada = guardarProductos($archivo, []);

$final = cargarProductos($archivo);

verificar(
    "Eliminar producto",
    $eliminacionGuardada && $final === []
);

// Eliminar archivo temporal
if (file_exists($archivo)) {
    unlink($archivo);
}

// Mostrar resumen
echo "\nResultado: $aprobadas de $pruebas pruebas aprobadas.\n";

if ($aprobadas !== $pruebas) {
    echo "Algunas pruebas no finalizaron correctamente.\n";
    exit(1);
}

echo "Todas las pruebas finalizaron correctamente.\n";

