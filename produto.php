<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $codigo = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $preco = $_POST["preco"];
    $cod_barras = $_POST["cod_barras"];
    $local_img = $_POST["local_img"];

    $mysqli = new mysqli("localhost", "root", "12345678", "dsnoite");



    $ResultadoDoBanco = $mysqli->query("  insert into dsnoite.tb_produto(codigo, descricao, preco, cod_barras, local_img) values ('$codigo', '$descricao', '$preco', '$cod_barras', '$local_img' )  ");
    

    if ($mysqli->connect_error) {
        die("Falha na conexão: " . $mysqli->connect_error);
    }

    if ($stmt->execute()) {
        echo alert('Produto cadastrado com sucesso!');
    } else {
        echo alert('Erro ao cadastrar produto: " . $stmt->error . "');
    }

    $stmt->close();
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto | Etec BG</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <table align="center" border="0">
        <tr>
            <td>
                <h2 align="center">Cadastro de Produto</h2>
                <form method="POST">
                    <table>
                        <tr>
                            <td><label><b>Código funcional:</b></label></td>
                            <td><input type="text" name="nome" required></td>
                        </tr>

                        <tr>
                            <td><label><b>Descrição:</b></label></td>
                            <td><textarea name="descricao" rows="3" required></textarea></td>
                        </tr>

                        <tr>
                            <td><label><b>Preço (R$):</b></label></td>
                            <td><input type="number" name="preco" step="0.01" min="0" required></td>
                        </tr>

                        <tr>
                            <td><label><b>Códgio de barras:</b></label></td>
                            <td><input type="number" name="cod_barras" min="0" required></td>
                        </tr>

                        <tr>
                            <td><label><b>local-_img></label></td>
                            <td><input type="text" name="local_img"></td>
                        </tr>

                        <tr><td><br></td></tr>

                        <tr>
                            <td colspan="2" align="center">
                                <button type="submit" class="botao-login">Cadastrar</button>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" align="center">
                                <a href="login.php"><i>Voltar ao inicio</i></a>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" align="center">
                                <br><br><br>
                                <p style="font-size: 8px;">
                                    © 2021-2025 Development.Academy.com, Inc. ou suas afiliadas.
                                </p>
                            </td>
                        </tr>
                    </table>
                </form>
            </td>
        </tr>
    </table>
</body>
</html>
