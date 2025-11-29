<?php
session_start();

// Teste: confirma se este é o arquivo certo que está abrindo
// ---------------------------------------------
// REMOVA ESTA LINHA DEPOIS DE TESTAR
// die("ESTE É O ARQUIVO CERTO");
//
//
// ---------------------------------------------

// 🔐 Verificação de acesso
if (!isset($_SESSION['acesso_produtos']) || $_SESSION['acesso_produtos'] !== true) {
    header("Location: login_produtos.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff7ac4, #ffb8e8);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 380px;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
            text-align: center;
        }

        h2 {
            color: #ff2e97;
            font-weight: bold;
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
            color: #ff2e97;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            text-align: left;
        }

        input, textarea {
            width: 95%;
            padding: 12px;
            border: 2px solid #ffc5e7;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: 0.25s;
            margin-bottom: 15px;
        }

        input:focus, textarea:focus {
            border-color: #ff2e97;
            box-shadow: 0 0 8px rgba(255, 0, 140, 0.3);
        }

        textarea {
            height: 80px;
            resize: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #ff2e97;
            color: white;
            border: none;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #e60073;
            box-shadow: 0 0 12px rgba(255, 0, 128, 0.4);
        }

        .msg {
            margin-top: 15px;
            background: #ffe4f2;
            padding: 12px;
            border-left: 4px solid #ff2e97;
            border-radius: 6px;
            color: #7a0040;
            font-size: 15px;
        }
    </style>

</head>
<body>

<div class="container">
    <h2>Cadastrar Produto</h2>

    <form method="POST">

        <label>Nome do Produto</label>
        <input type="text" name="nome" required>

        <label>Quantidade</label>
        <input type="number" name="qtd" required>

        <label>Descrição</label>
        <textarea name="descricao"></textarea>

        <label>Valor (R$)</label>
        <input type="number" name="valor" step="0.01" required>

        <button type="submit">Cadastrar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nome = $_POST["nome"];
        $qtd = $_POST["qtd"];
        $descricao = $_POST["descricao"];
        $valor = $_POST["valor"];

        try {
            $pdo = new PDO("mysql:host=localhost;dbname=estacio2025;charset=utf8", "root", "");

            $sql = $pdo->prepare("INSERT INTO produtos (nome, qtd, descricao, valor)
                                  VALUES (:n, :q, :d, :v)");

            $sql->bindValue(":n", $nome);
            $sql->bindValue(":q", $qtd);
            $sql->bindValue(":d", $descricao);
            $sql->bindValue(":v", $valor);

            if ($sql->execute()) {
                echo "<div class='msg'>Produto cadastrado com sucesso!</div>";
            } else {
                echo "<div class='msg'>Erro ao cadastrar produto!</div>";
            }

        } catch (PDOException $e) {
            echo "<div class='msg'>Erro no banco: ".$e->getMessage()."</div>";
        }
    }
    ?>
</div>

</body>
</html>
