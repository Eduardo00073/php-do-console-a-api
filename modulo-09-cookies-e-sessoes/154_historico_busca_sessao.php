<?php
/**
 * Exercício 154 — Histórico de Buscas Recentes na Sessão
 *
 * @description Armazena os últimos termos buscados pelo usuário.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    histórico dinâmico, array_unshift em $_SESSION
 */
session_start();
if (!isset($_SESSION['historico'])) $_SESSION['historico'] = [];

if (!empty($_GET['q'])) {
    $termo = trim($_GET['q']);
    array_unshift($_SESSION['historico'], $termo);
    $_SESSION['historico'] = array_slice(array_unique($_SESSION['historico']), 0, 5); // guarda 5 últimos
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Histórico de Busca</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Busca AVA — Pesquisar Aulas</h2>
    <form method="GET">
        <input type="text" name="q" placeholder="Ex: Scratch, Arduino..." required>
        <button type="submit">Pesquisar</button>
    </form>

    <h3>Buscas Recentes:</h3>
    <ul>
        <?php foreach ($_SESSION['historico'] as $h): ?>
            <li><a href="?q=<?= urlencode($h) ?>"><?= htmlspecialchars($h) ?></a></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>