<?php
$localhost = "localhost";
$username = "root";
$password = "";
$database = "loja";

$conn = new mysqli($localhost, $username, $password, $database);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>