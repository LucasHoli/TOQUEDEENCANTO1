<?php 
    require '../Classes/usuario.php';
    $usuario = new Usuario();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">

    <title>Cadastro de Usuário</title>

    <style>
        body {
            background: #ffb6da; /* rosa claro */
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 25px;
            width: 350px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(255, 0, 120, 0.3);
            text-align: center;
        }

        h2 {
            color: #ff2e97;
            margin-bottom: 20px;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: 2px solid #ff2e97;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #e60073;
        }

        input[type="submit"] {
            background: #ff2e97;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            border: none;
        }

        input[type="submit"]:hover {
            background: #e60073;
        }

        .ja-cadastrado {
            margin-top: 10px;
            font-size: 14px;
        }

        .ja-cadastrado a {
            color: #ff2e97;
            font-weight: bold;
            text-decoration: none;
        }

        .ja-cadastrado a:hover {
            text-decoration: underline;
        }

        .msg-sucesso {
            margin-top: 15px;
            background: #ffe4f2;
            padding: 10px;
            border-radius: 8px;
            color: #d1006f;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>CADASTRO DE USUÁRIO</h2>

        <form method="post">
            <input type="text" name="nome" placeholder="Digite seu nome">
            <input type="email" name="email" placeholder="Digite seu email">
            <input type="text" name="endereco" placeholder="Digite seu endereço">
            <input type="text" name="cidade" placeholder="Digite sua cidade">
            <input type="text" name="estado" placeholder="Digite seu estado">
            <input type="tel" name="telefone" placeholder="Digite seu telefone">
            <input type="password" name="senha" placeholder="Digite sua senha">
            <input type="password" name="Confsenha" placeholder="Confirme sua senha">

            <input type="submit" value="CADASTRAR">

            <div class="ja-cadastrado">
                Já é cadastrado? <a href="login.php">Clique aqui</a>.
            </div>
        </form>

        <?php 
            if(isset($_POST['nome']))
            {
                $nome = $_POST['nome'];
                $endereco = $_POST['endereco'];
                $cidade = $_POST['cidade'];
                $estado = $_POST['estado'];
                $telefone = $_POST['telefone'];
                $email = $_POST['email'];
                $senha = $_POST['senha'];
                $confsenha = addslashes($_POST['Confsenha']);

                if(!empty($nome) && !empty($endereco) && !empty($cidade) && !empty($estado) && !empty($telefone) && !empty($email) && !empty($senha))
                {
                    $usuario->conectar("estacio2025","localhost", "root", "");
                    if($usuario->msgErro == "")
                    {
                        if($senha == $confsenha)
                        {
                            if($usuario->cadastrarUsuario($nome,$endereco,$cidade,$estado,$telefone,$email, $senha)){
                                echo "<div class='msg-sucesso'>Usuário cadastrado com sucesso!</div>";
                            } else {
                                echo "<div class='msg-sucesso'>Usuário já cadastrado.</div>";
                            }
                        } 
                        else {
                            echo "<div class='msg-sucesso'>Senhas não conferem!</div>";
                        }
                    } 
                    else {
                        echo "<div class='msg-sucesso'>Erro: ".$usuario->msgErro."</div>";
                    }
                }
            }
        ?>
    </div>

</body>
</html>
``
