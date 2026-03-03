<?php
$host = "db";
$user = "root";
$password = "root";
$database = "testdb";

$tries = 5;
while ($tries > 0) {
    $conn = @new mysqli($host, $user, $password, $database);
    if (!$conn->connect_error) break;
    $tries--;
    sleep(2); // espera 2 segundos y reintenta
}

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>Hola Mundo desde PHP con Docker </h1>";
echo "Conectado exitosamente a MySQL!";
?>