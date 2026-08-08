<?php
/**
 * Exercício 147 — Lendo Cookies Salvos
 *
 * @description Recupera o valor do cookie com a superglobal $_COOKIE.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    $_COOKIE, operador null coalescing
 */

$tema = $_COOKIE['tema_preferido'] ?? 'light';

$bg = ($tema === 'dark') ? '#222' : '#fff';
$cor = ($tema === 'dark') ? '#fff' : '#333';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Tema Aplicado</title></head>
<body style="background: <?= $bg ?>; color: <?= $cor ?>; font-family: sans-serif; padding: 30px;">
    <h2>Página com Tema Dinâmico via Cookie</h2>
    <p>O tema ativo lido do navegador é: <strong><?= strtoupper($tema) ?></strong></p>
    <a href="148_excluindo_cookies.php" style="color: <?= $cor ?>;">Deletar Cookie e Resetar</a>
</body>
</html>