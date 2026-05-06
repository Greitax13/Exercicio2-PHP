<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro Futurista</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>
<div class="card">
    <h1>Cadastro de Usuário</h1>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="number" name="idade" placeholder="Idade" required>
        <button type="submit" name="salvar">Salvar</button>
        <button type="submit" name="mostrar" formnovalidate>Mostrar</button>
        <button type="submit" name="limpar" formnovalidate>Limpar</button>
    </form>

    <div class="resultado">
    <?php

    $arquivo = "usuarios.json";

    // SALVAR
    if (isset($_POST["salvar"])) {

        $novo = [
            "nome" => $_POST["nome"],
            "email" => $_POST["email"],
            "idade" => $_POST["idade"]
        ];

        if (file_exists($arquivo)) {
            $dados = json_decode(file_get_contents($arquivo), true);
        } else {
            $dados = [];
        }

        $dados[] = $novo;

        file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT));

        echo "<p>Usuário salvo com sucesso!</p><p><hr></p>";
    }

    // MOSTRAR
    if (isset($_POST["mostrar"])) {

        if (file_exists($arquivo)) {
            $dados = json_decode(file_get_contents($arquivo), true);

            if (!empty($dados)) {
                foreach ($dados as $user) {
                    echo "<p><strong>Nome:</strong> {$user["nome"]}</p>";
                    echo "<p><strong>Email:</strong> {$user["email"]}</p>";
                    echo "<p><strong>Idade:</strong> {$user["idade"]}</p>";
                    echo "<hr>";
                }
            } else {
                echo "<p>Nenhum usuário cadastrado.</p><p><hr></p>";
            }

        } else {
            echo "<p>Arquivo ainda não existe.</p><p><hr></p>";
        }
    }
    if (isset($_POST["limpar"])) {
        // DELETAR O ARQUIVO
        if (file_exists($arquivo)) {
            unlink($arquivo);
            echo "<p>Dados limpos com sucesso!</p><p><hr></p>";
        } else {
            echo "<p>Arquivo já está limpo.</p><p><hr></p>";
        }
    }
    ?>
    </div>
    <a href="../" class="btn-voltar">⬅ Voltar</a>
</div>
</body>
</html>