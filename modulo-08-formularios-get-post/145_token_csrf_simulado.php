<?php
/**
 * Exercício 145 — Simulação de Proteção contra CSRF
 *
 * @description Implementa verificação de Token CSRF em formulários POST.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    CSRF Token, segurança em formulários, $_SESSION
 */
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

$status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenEnviado = $_POST['csrf_token'] ?? '';
    if (hash_equals($_SESSION['csrf_token'], $tokenEnviado)) {
        $status = "<p style='color:green;'>✓ Ação autorizada! Token CSRF válido.</p>";
    } else {
        $status = "<p style='color:red;'>✗ ERRO: Tentativa de ataque CSRF detectada!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Proteção CSRF</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Painel Seguro — Ação Crítica</h2>
    <?= $status ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <button type="submit">Executar Reboot no Servidor AVA</button>
    </form>
</body>
</html>