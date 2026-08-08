<?php
/**
 * Exercício 146 — Criando Cookies de Preferência de Tema
 *
 * @description Grava preferências do usuário no navegador com setcookie().
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    setcookie(), tempo de expiração, escopo de cookie
 */

$tempo = time() + (86400 * 30); // 30 dias
setcookie("tema_preferido", "dark", $tempo, "/");

?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Cookie de Tema</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Preferência de Tema Gravada!</h2>
    <p>O cookie <code>tema_preferido = dark</code> foi salvo no seu navegador.</p>
    <a href="147_lendo_cookies_tema.php">Verificar tema aplicado »</a>
</body>
</html>