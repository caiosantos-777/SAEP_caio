<?php
session_start();
require 'conexao.php';

$msg = '';

if (isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}

if (isset($_GET['expirada'])) {
    $msg = 'Sessão expirada, faça login novamente';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM usuario WHERE email = ?');
    $stmt->execute([$_POST['email']]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($_POST['senha'], $u['senha'])) {
        $_SESSION['id_usuario'] = $u['id_usuario'];
        $_SESSION['nome'] = $u['nome'];
        $_SESSION['ultimo_acesso'] = time();
        header('Location: index.php');
        exit;
    }
    $msg = 'Usuário ou senha inválidos';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Clínica Bem Viver</title>
</head>
<body>
    <h1>Clínica Bem Viver</h1>

    <?php if ($msg) echo "<p style='color:red'>$msg</p>"; ?>

    <form method="post">
        Usuário: <input type="usuario" name="usuario" required><br><br>
        Senha: <input type="password" name="senha" required><br><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>
