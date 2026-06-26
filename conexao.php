<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "mobileams";

$con = mysqli_connect($host, $usuario, $senha, $banco);

if (!$con) {
    die("Erro na conexão: " . mysqli_connect_error());
}

?>