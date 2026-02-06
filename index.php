
<?php
session_start();
include "controle/conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $conn->prepare(
        "SELECT id, nome FROM usuarios 
         WHERE email = ? AND senha = ?"
    );
    $stmt->bind_param("ss", $email, $senha);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        $stmt->bind_result($id, $nome);
        $stmt->fetch();

       $_SESSION['usuario_id'] = $id;
$_SESSION['usuario_nome'] = $nome;
$_SESSION['usuario_email'] = $email;

// define perfil
if ($email === 'adm@gmail.com') {
    $_SESSION['perfil'] = 'adm';
} else {
    $_SESSION['perfil'] = 'usuario';
}

header("Location: home.php");
exit;

    $stmt->close();
}
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
      
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #2d97ddff, #81C784); /* tons de verde */
            background-color: #99d9d9;
        }

        .login-container {
            display: flex;
            width: 1000px;
            height: 700px;
            max-width: 90%;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .login-left {
            flex: 1;
            background: #e8f5e9; /* leve tom verde */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-left img {
            width: 150px;
        }

        .login-right {
            flex: 1;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            margin-bottom: 30px;
            color: #333;
            font-weight: 700;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 20px;
            border-radius: 50px;
            border: 1px solid #ccc;
            outline: none;
            transition: all 0.3s;
        }

        .input-group input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
        }

        .btn-login {
            padding: 15px;
            width: 100%;
            border: none;
            border-radius: 50px;
            background-color: #4CAF50;
            color: #fff;
            font-weight: 600;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-login:hover {
            background-color: #43A047;
        }

        .links {
            margin-top: 15px;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
        }

        .links a {
            color: #4CAF50;
            text-decoration: none;
        }

        .links a:hover {
            text-decoration: underline;
        }

       @media (max-width: 768px) {
    .login-container {
        flex-direction: column;
    }
}

    .login-left,
    .login-right {
        width: 100%;
    }

    .login-right {
        padding: 40px 20px;
    }


        .login-left {
    flex: 1;
    background: #e8f5e9;
    display: flex;
    flex-direction: column;   /* ESSENCIAL */
    justify-content: center;
    align-items: center;
    padding: 40px;
    text-align: center;
}

.login-left img {
    width: 180px;
    margin-bottom: 20px;
    display: block;
}

.logo-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.logo-box img {
    width: 180px;
    margin-bottom: 20px;
}



            .login-right {
                padding: 40px 20px;
            }
        
    </style>
</head>
<body>
    <div class="login-container">
       <div class="login-left">
    <img src="logo.png" alt="Logo">
    <h1 style="color: gray;">
        Roteiro Informatizado da Vigilância Sanitária
    </h1>
</div>


        <div class="login-right">
            <h2>Bem vindo (a)</h2>
            <?php if (!empty($erro)): ?>
    <div style="
        background:#fdecea;
        color:#b71c1c;
        padding:12px;
        border-radius:8px;
        margin-bottom:20px;
        text-align:center;
        font-weight:500;
    ">
        <?= $erro ?>
    </div>
<?php endif; ?>
            <form action="" method="POST">
                <div class="input-group">
                    <input type="email" name="email" placeholder="E-mail" required>
                </div>
                <div class="input-group">
                    <input type="password" name="senha" placeholder="Senha" required>
                </div>
                <button class="btn-login" type="submit">Login</button>
            </form>
            <div class="links">
                <a href="#">Esqueceu a senha?</a>
                
            </div>
        </div>
    </div>
</body>
</html>
