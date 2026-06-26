<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include("conexao.php");

$usuario = $_POST["usuario"];
$senha = $_POST["senha"];

$sql = "SELECT * FROM login_geo
        WHERE usuario='$usuario'
        AND senha='$senha'";

$resultado = mysqli_query($con, $sql);

if(mysqli_num_rows($resultado) > 0){

    $dados = mysqli_fetch_assoc($resultado);

    echo json_encode(array(

        "status" => "sucesso",

        "usuario" => $dados["usuario"],

        "tipo_usuario" => $dados["tipo_usuario"]

    ));

}else{

    echo json_encode(array(

        "status" => "erro",

        "mensagem" => "Usuário ou senha inválidos"

    ));

}

mysqli_close($con);

?>