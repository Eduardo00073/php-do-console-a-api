<?php
/**
 * Exercício 150 — Autenticação e Proteção de Páginas com Sessão
 *
 * @description Garante que apenas usuários com sessão ativa acessem a página.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    autenticação por sessão, controle de acesso
 */
session_start();

if (!isset($_SESSION['usuario'])) {
    echo "<h2>Acesso Negado!</h2><p>Você precisa se autenticar primeiro.</p><a href='149_iniciando_sessoes.php'>Fazer Login</a>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Área Restrita AVA</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Painel Restrito de Robótica</h2>
    <p>Bem-vindo, <strong><?= $_SESSION['usuario'] ?></strong> (<?= $_SESSION['perfil'] ?>)</p>
    <p>Sessão ativa desde: <?= $_SESSION['login_time'] ?></p>
    <hr>
    <a href="151_encerrando_sessao.php">Encerrar Sessão (Logout)</a>
</body>
</html>