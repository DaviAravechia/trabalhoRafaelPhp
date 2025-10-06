<?php
// Verifica login via cookie
if (!isset($_COOKIE['usuario_logado'])) {
    header("Location: login.php");
    exit;
}

$usuario = htmlspecialchars($_COOKIE['usuario_logado']);
?>