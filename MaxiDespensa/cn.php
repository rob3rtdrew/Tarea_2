<?php
$host = 'localhost';
$usuario = 'root';
$contraseña = '';
$basedatos = 'productos';

$conexion = mysqli_connect($host, $usuario, $contraseña, $basedatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$marca = $_POST['marca'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];

$sql = "INSERT INTO productos (codigo, nombre, marca, precio, cantidad) VALUES ('$codigo', '$nombre', '$marca', '$precio', '$cantidad')";

if (mysqli_query($conexion, $sql)) {
    echo "<h2>Datos recibidos</h2>";
    echo "<p><strong>Código:</strong> $codigo</p>";
    echo "<p><strong>Nombre:</strong> $nombre</p>";
    echo "<p><strong>Marca:</strong> $marca</p>";
    echo "<p><strong>Precio:</strong> $precio</p>";
    echo "<p><strong>Cantidad:</strong> $cantidad</p>";
} else {
    echo "Error al guardar: " . mysqli_error($conexion);
}