<?php
require_once "../Classes/usuario.php";
$u = new Usuario();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        /* ===== FUNDO ===== */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff7ac4, #ffb8e8);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== CONTAINER DO FORM ===== */
        .container {
            background: #fff;
            padding: 35px;
            width: 350px;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            text-align: center;
        }

        /* ===== TÍTULO ===== */
        h2 {
            color: #ff2e97;
            font-weight: bold;
            margin-bottom: 20px;
        }

        /* ===== INPUTS ===== */
        input {
            width: 90%;
            padding: 12px;
            border: 2px solid #ffc5e7;
            border-radius: 8px;
            margin-bottom: 12px;
            outline: none;
            transition: 0.25s;
            font-size: 15px;
        }

        input:focus {
            border-color: #ff2e97;
            box-shadow: 0 0 8px rgba(255, 0, 128, 0.3);
        }

        /* ===== BOTÃO ===== */
        button {
            width: 95%;
            padding: 12px;
            border: none;
            background: #ff2e97;
            color: #fff;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: #e60072;
            box-shadow: 0 0 12px rgba(255, 0, 128, 0.4);
        }

        /* ===== ERRO ===== */
        .msg-erro {
            margin-top: 15px;
            background: #ffd3e9;
            padding: 10px;
            border-left: 4px solid #ff2e97;
            border-radius: 6px;
            color: #7a0040;
            font-size: 14px;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>LOGIN</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Digite seu email" required>
        <input type="password" name="senha" placeholder="Digite sua senha" required>
        <button type="submit">Entrar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        $u->conectar("estacio2025", "localhost", "root", "");

        if ($u->msgErro == "")
        {
            global $pdo;

            $sql = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = :e AND senha = :s");
            $sql->bindValue(":e", $email);
            $sql->bindValue(":s", $senha);
            $sql->execute();

            if ($sql->rowCount() > 0)
            {
                $dado = $sql->fetch();
                session_start();
                $_SESSION['id_usuario'] = $dado['id_usuario'];

                header("Location: areaRestrita.php");
                exit();
            }
            else
            {
                echo "<div class='msg-erro'>Email ou senha incorretos!</div>";
            }
        }
        else
        {
            echo "<div class='msg-erro'>Erro: ".$u->msgErro."</div>";
        }
    }
    ?>

</div>

</body>
</html>
