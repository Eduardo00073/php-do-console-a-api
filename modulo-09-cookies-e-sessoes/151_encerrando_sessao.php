<?php
/**
 * Exercício 151 — Destruindo Sessões (Logout)
 *
 * @description Limpa todas as variáveis e destrói a sessão atual.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    session_unset(), session_destroy(), logout
 */
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Logout Concluído</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Logout Realizado!</h2>
    <p>Sua sessão foi completamente encerrada.</p>
    <a href="149_iniciando_sessoes.php">Voltar à tela de login »</a>
</body>
</html>