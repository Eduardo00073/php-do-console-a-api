<?php
/**
 * Exercício 156 — Sistema de Mensagens Flash com Sessão
 *
 * @description Exibe uma mensagem apenas uma vez e a remove da sessão.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    flash messages, gravação e deleção imediata na sessão
 */
session_start();

if (isset($_POST['acao'])) {
    $_SESSION['flash'] = "Nota do simulado OBI gravada com sucesso!";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$msgFlash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']); // Remove após capturar
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Mensagens Flash</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Lançamento OBI</h2>
    <?php if ($msgFlash): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px;">
            <?= $msgFlash ?>
        </div>
    <?php endif; ?>

    <form method="POST" style="margin-top: 15px;">
        <button type="submit" name="acao" value="1">Salvar Nota</button>
    </form>
</body>
</html>