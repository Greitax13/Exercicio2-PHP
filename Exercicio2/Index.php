<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Venda Futurista</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>
<div class="card">
    <h1>Venda</h1>
    <form method="POST">
        <input type="text" name="cliente" placeholder="Nome do Cliente" required>
        <label class="vip">
            <input type="checkbox" name="vip"> Cliente VIP
        </label>
        <input type="text" name="produto" placeholder="Nome do Produto" required>
        <input type="number" name="estoque" placeholder="Qtd em Estoque" required>
        <input type="number" step="0.01" name="valor" placeholder="Valor Unitário" required>
        <input type="number" name="vendida" placeholder="Qtd Vendida" required>
        <button type="submit" name="salvar">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $cliente = $_POST["cliente"];
        $vip = isset($_POST["vip"]);
        $produto = $_POST["produto"];
        $estoque = (int) $_POST["estoque"];
        $valor = (float) $_POST["valor"];
        $vendida = (int) $_POST["vendida"];

        function real($v) {
            return number_format($v, 2, ',', '.');
        }

        echo "<div class='resultado'>";

        if ($vendida > $estoque) {
            echo "<p class='erro'>Quantidade insuficiente!</p>";
        } else {

            if ($vip) {
                $valorFinal = $valor - ($valor * 0.20);
            } else {
                $valorFinal = $valor;
            }

            $total = $valorFinal * $vendida;

            echo "<p>Cliente: $cliente</p>";
            echo "<p>VIP: " . ($vip ? "Sim" : "Não") . "</p>";
            echo "<p>Produto: $produto</p>";
            echo "<p>Estoque: $estoque</p>";
            echo "<p>Valor Unitário: R$ " . real($valorFinal) . "</p>";
            echo "<p>Quantidade Vendida: $vendida</p>";
            echo "<p class='total'>Total: R$ " . real($total) . "</p>";
        }
        echo "</div>";
    }
    ?>
    <br>
    <a href="../" class="btn-voltar">⬅ Voltar</a>
</div>
</body>
</html>