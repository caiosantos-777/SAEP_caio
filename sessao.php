<?php
session_start();

$login = str_contains($_SERVER["SCRIPT_NAME"], "/public/") ? "../index.php" : "index.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: " . $login);
    exit;
}

if (time() - $_SESSION["atividade"] >= 300) {
    session_destroy();
    header("Location: " . $login . "?expirada=1");
    exit;
}

$_SESSION["atividade"] = time();
require __DIR__ . "/funcoes.php";
