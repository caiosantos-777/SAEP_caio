<?php require "infra/sessao.php"; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Clínica Bem Viver</title>
</head>
<body>
    <h1>Clínica Bem Viver</h1>
    <p>Olá, <?= h($_SESSION["nome"]) ?>!</p>
    <ul>
        <li><a href="pacientes.php">Pacientes</a></li>
        <li><a href="medicos.php">Médicos</a></li>
        <li><a href="consultas.php">Consultas</a></li>
    </ul>
    <form method="post" action="sair.php"><button>Sair</button></form>
</body>
</html>
