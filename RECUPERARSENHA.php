<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mysqli  = new mysqli("localhost", "root", "12345678", "dsnoite");

    $email = $_POST["email"];
    $senha1 = $_POST["senha1"];
    $senha2 = $_POST["senha2"];
    
    $ResultadoDoBanco = $mysqli->query("UPDATE * FROM dsnoite.tb_usuario where email = '$usuario'  ");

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
        <h1>RECUPERE SUA SENHA</h1>
        <table>
            <br><br><br><br>
            <tr>
                <td><label><b>Email:</b></label></td>
                <td><input type="text" name="email" required></td>
            </tr>
            <tr>
                <td><label><b>Nova senha:</b></label></td>
                <td><input type="text" name="senha1" required></td>
            </tr>
            <tr>
                <td><label><b>Confirmar senha:</b></label></td>
                <td><input type="text" name="senha2" required></td>
            </tr>
        </table>
           <tr>
                <td colspan="2" align="center">
                    <button type="submit" class="botao-login">Redefinir</button>
                 </td>
                        </tr>  
    </form>




    
</body>
</html>