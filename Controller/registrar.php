<?php
// controller/registrar.php

// 1. Forzar salida estricta en JSON limpio
header("Content-Type: application/json; charset=UTF-8");

// 2. Apuntar correctamente a la carpeta 'model' en inglés
require_once '../Model/conexion.php';
require_once '../Model/Producto.php';

$database = new DB();
$db = $database->getConnection();

if (!$db) {
    echo json_encode([
        "success" => false,
        "message" => "Error crítico: Conexión con MySQL nula.",
        "accion"  => "Conectar",
        "errors"  => ["Database connection instance is null."]
    ]);
    exit;
}

$producto = new Producto($db);
$accion = isset($_POST['Accion']) ? $_POST['Accion'] : (isset($_GET['Accion']) ? $_GET['Accion'] : '');

$response = [
    "success" => false,
    "message" => "Acción no válida o no especificada.",
    "accion"  => $accion,
    "errors"  => []
];

function validarCampos($post, $esModificacion = false) {
    $errors = [];
    if (empty($post['Codigo'])) $errors[] = "El código del ítem es obligatorio.";
    if (empty($post['Producto'])) $errors[] = "El nombre del producto es obligatorio.";
    if (empty($post['Precio']) || !is_numeric($post['Precio']) || $post['Precio'] < 0) {
        $errors[] = "El precio debe ser un número válido mayor o igual a cero.";
    }
    
    $minCantidad = $esModificacion ? 0 : 1;
    if (!isset($post['Cantidad']) || !is_numeric($post['Cantidad']) || $post['Cantidad'] < $minCantidad) {
        $errors[] = "La cantidad debe ser mayor o igual a $minCantidad.";
    }
    return $errors;
}

switch ($accion) {
    case 'Guardar':
        $errors = validarCampos($_POST, false);
        if (!empty($errors)) {
            $response['message'] = "Errores de validación en el formulario.";
            $response['errors'] = $errors;
            echo json_encode($response);
            exit;
        }

        $producto->codigo = $_POST['Codigo'];
        $producto->producto = $_POST['Producto'];
        $producto->precio = $_POST['Precio'];
        $producto->cantidad = $_POST['Cantidad'];

        if ($producto->guardar()) {
            $response['success'] = true;
            $response['message'] = "¡Producto registrado exitosamente!";
        } else {
            $response['message'] = "Error interno de MySQL al insertar.";
        }
        break;

    case 'Modificar':
        if (empty($_POST['Id'])) {
            $response['message'] = "Falta el ID del producto.";
            echo json_encode($response);
            exit;
        }

        $errors = validarCampos($_POST, true);
        if (!empty($errors)) {
            $response['message'] = "Errores de validación en la actualización.";
            $response['errors'] = $errors;
            echo json_encode($response);
            exit;
        }

        $producto->id = $_POST['Id'];
        $producto->codigo = $_POST['Codigo'];
        $producto->producto = $_POST['Producto'];
        $producto->precio = $_POST['Precio'];
        $producto->cantidad = $_POST['Cantidad'];

        if ($producto->editar()) {
            $response['success'] = true;
            $response['message'] = "¡Producto actualizado correctamente!";
        } else {
            $response['message'] = "Error interno de MySQL al actualizar.";
        }
        break;

    case 'Listar':
        $productos = $producto->buscarTodos();
        echo json_encode($productos);
        exit;

    case 'BuscarPorId':
        $id = isset($_GET['Id']) ? $_GET['Id'] : null;
        if ($id) {
            $datosProducto = $producto->buscarPorId($id);
            if ($datosProducto) {
                echo json_encode(["success" => true, "data" => $datosProducto]);
                exit;
            }
        }
        echo json_encode(["success" => false, "message" => "El producto no existe."]);
        exit;
}

echo json_encode($response);
exit;
?>