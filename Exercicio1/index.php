<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produto Futurista</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>
<div class="card">
    <h1>Produto</h1>
    <?php
    $produto = [
        "nome" => "Notebook Gamer",
        "preco" => 12574.45,
        "qtestoque" => 5
    ];
    $total = $produto["preco"] * $produto["qtestoque"];
    function formatarReal($valor) {
        return number_format($valor, 2, ',', '.');
    }
    ?>
    <p>Nome: <?= $produto["nome"]; ?></p>
    <p>Preço: <?= formatarReal($produto["preco"]); ?></p>
    <p>Quantidade em Estoque: <?= $produto["qtestoque"]; ?></p>
    <p class="total">Total do estoque: <?= formatarReal($total); ?></p>
    <a href="../" class="btn-voltar">⬅ Voltar</a>
</div>
</body>
</html>