<?php
/**
 * Exercício 153 — Contador de Visitas com Cookie
 *
 * @description Conta quantas vezes o usuário visitou a página guardando o valor em cookie.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    contador persistente via cookie
 */
$visitas = intval($_COOKIE['contador_visitas'] ?? 0) + 1;
setcookie("contador_visitas", $visitas, time() + (86400 * 365), "/");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Contador de Visitas</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Bem-vindo de volta!</h2>
    <p>Você já visitou esta página <strong><?= $visitas ?></strong> vez(es).</p>
</body>
</html>