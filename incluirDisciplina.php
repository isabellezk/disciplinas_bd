<?php
    require_once("conexao.php");

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $cod = $_GET['cod'];
        $nome = $_GET['nome'];
        $sigla = $_GET['sigla'];
        $carga = $_GET['carga'];

        $sql = "INSERT INTO disciplinas (cod, nome, sigla, carga) VALUES ('$cod', '$nome', '$sigla', '$carga')";

        $resultado = $con->query($sql);

        $retorno = json_encode($resultado);
        echo $retorno;
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incluir disciplina</title>
</head>
<body>
    <script>
        function incluirDisciplina(){
            let cod = document.getElementById("cod").value;
            let nome = document.getElementById("nome").value;
            let sigla = document.getElementById("sigla").value;
            let carga = document.getElementById("carga").value;

            console.log("cod: " + cod + " nome: " + nome + " sigla: " + sigla + " carga: " + carga);

            if (cod == "" || nome == "" || sigla == "" || carga == ""){
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function(){
                if (this.readyState == 4 && this.status == 200){
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4){
                    document.getElementById("msg").innerHTML = "Erro ao incluir disciplina.";
                }
            };

            xmlhttp.open("POST","http://localhost/DAW/disciplinas_bd/incluirDisciplina.php?cod=" 
                        + encodeURIComponent(cod) + "&nome=" + encodeURIComponent(nome) + "&sigla=" 
                        + encodeURIComponent(sigla) + "&carga=" + encodeURIComponent(carga));

            xmlhttp.send();
            console.log("Requisição enviada.");
        }
    </script>


    <h1>Incluir disciplina</h1>

    <form action="" method="POST">
        Código: <input type="number" id="cod" name="cod" required>
        <br><br>

        Nome: <input type="text" id="nome" name="nome" required>
        <br><br>

        Sigla: <input type="text" id="sigla" name="sigla" required>
        <br><br>

        Carga: <input type="number" id="carga" name="carga" required>
        <br><br>

        <input type="button" value="Incluir Disciplina" onclick="incluirDisciplina()">
    </form>

    <p id="msg"></p>
</body>
</html>