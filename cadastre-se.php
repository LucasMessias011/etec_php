<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $usuario = $_POST["nome_usuario"];
    $senha = $_POST["senha_usuario"];

    //conectar no banco de dados
    $mysqli  = new mysqli("localhost", "root", "12345678", "dsnoite");

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    
    <form method="post">
        <h2>Cadastro</h2>
        <table>
            <br><br><br><br>
            <tr>
                <td><label><b>Nome usuario:</b></label></td>
                <td><input type="text" name="nome_usuario" required></td>
            </tr>
            <tr>
                <td><label><b>Senha usuario:</b></label></td>
                <td><input type="text" name="senha_usuario" required></td>
            </tr>
        </table>
        <button type="submit" class="botao-login"> Salvar e entrar </button>
    </form>
</body>
</html>