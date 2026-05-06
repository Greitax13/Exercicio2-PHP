<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Busca CEP</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>
<div class="card">
    <h1>Buscar CEP</h1>
    <form method="POST">
        <input type="text" name="cep" placeholder="Digite o CEP" required>
        <button type="submit">Buscar</button>
    </form>

    <div class="resultado">
    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $cep = preg_replace('/[^0-9]/', '', $_POST["cep"]);
        if (strlen($cep) == 8) {
            $url = "https://viacep.com.br/ws/$cep/json/";
            $resposta = file_get_contents($url);
            if ($resposta) {
                $dados = json_decode($resposta, true);
                if (!isset($dados["erro"])) {
                    echo "<p><strong>Rua:</strong> {$dados["logradouro"]}</p>";
                    echo "<p><strong>Bairro:</strong> {$dados["bairro"]}</p>";
                    echo "<p><strong>Cidade:</strong> {$dados["localidade"]}</p>";
                    echo "<p><strong>Estado:</strong> {$dados["uf"]}</p>";
                } else {
                    echo "<p class='erro'>CEP não encontrado.</p>";
                }
            } else {
                echo "<p class='erro'>Erro ao consultar API.</p>";
            }
        } else {
            echo "<p class='erro'>CEP inválido.</p>";
        }
    }
    ?>
    </div>
    <a href="../" class="btn-voltar">⬅ Voltar</a>
</div>
</body>
</html>