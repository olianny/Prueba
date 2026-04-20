<?php
include("config.php");

// Validar que existan los datos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$a = isset($_POST['a']) ? (int)$_POST['a'] : 0;
$b = isset($_POST['b']) ? (int)$_POST['b'] : 0;
$c = isset($_POST['c']) ? (int)$_POST['c'] : 0;
$d = isset($_POST['d']) ? (int)$_POST['d'] : 0;

$stmt = $conexion->prepare("INSERT INTO resultados (opcion_a, opcion_b, opcion_c, opcion_d) VALUES (?, ?, ?, ?)");

if ($stmt === false) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param("iiii", $a, $b, $c, $d);

if (!$stmt->execute()) {
    die("Error al ejecutar: " . $stmt->error);
}

$stmt->close();
header("Location: grafico.php");
exit;
?>