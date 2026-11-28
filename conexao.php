<?php 
    $host = "localhost";
    $usuario = "root";
    $senha = "";
    $banco = "disciplinas";

    $con = new mysqli($host, $usuario, $senha, $banco);

    if($con->connect_error){
        die ("Erro na conexão: " . $con->connect_error);
    }

    $con->set_charset("utf8mb4");
?>