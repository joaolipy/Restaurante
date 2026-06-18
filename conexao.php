<?php
$host = "127.0.0.1";
$usuario = "root";
$senha = "";
$banco = "sistema_restaurante";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}
?>