<?php
/**
 * Exercício 155 — Expiração de Sessão por Inatividade
 *
 * @description Encerra a sessão se o usuário ficar inativo por mais de N segundos.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    session timeout, expiração por inatividade
 */
session_start();
$limiteInatividade = 10; // 10 segundos para teste rápido

if (isset($_SESSION['ultimo_acesso'])) {
    $tempoInativo = time() - $_SESSION['ultimo_acesso'];
    if ($tempoInativo > $limiteInatividade) {
        session_unset();
        session_destroy();
        echo "<h2>Sessão Expirada por Inatividade!</h2><p>Sua sessão expira após 10s sem recarregar a página.</p>";
        exit;
    }
}
$_SESSION['ultimo_acesso'] = time();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Timeout Sessão</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Sessão Monitorada — Sistema de Segurança</h2>
    <p>Último acesso: <?= date("H:i:s", $_SESSION['ultimo_acesso']) ?></p>
    <p>Recarregue a página antes de 10 segundos para manter a sessão ativa.</p>
</body>
</html>