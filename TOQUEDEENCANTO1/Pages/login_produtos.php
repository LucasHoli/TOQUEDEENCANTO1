<?php
session_start();
<?php
session_start();

// se clicar ?logout=1 ele apaga o acesso
if (isset($_GET['logout'])) {
    unset($_SESSION['acesso_produtos']);
}
?>


$senhaCorreta = "12345"; // ajuste se quiser

if (isset($_POST['senha'])) {

    if ($_POST['senha'] === $senhaCorreta) {

        $_SESSION['acesso_produtos'] = true;
        header("Location: cadastrar_produto.php");
        exit;

    } else {
        $erro = "Senha incorreta!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Produtos</title>
</head>
<body>
    <h2>Login para Cadastro de Produtos</h2>

    <form method="POST">
        <input type="password" name="senha" placeholder="Digite a senha" required>
        <button type="submit">Entrar</button>
    </form>

    <p style="color:red;">
        <?= $erro ?? '' ?>
    </p>
</body>
</html>
