<?php
/**
 * Exercício 158 — Regeneração de ID de Sessão contra Fixação
 *
 * @description Regenera o ID da sessão com session_regenerate_id().
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    session_regenerate_id, prevenção de Session Fixation
 */
session_start();

$oldId = session_id();
session_regenerate_id(true); // Deleta a sessão antiga
$newId = session_id();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Regenerar ID Sessão</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Segurança de Sessão — Regeneração de Token</h2>
    <p>ID da Sessão Antigo: <code><?= $oldId ?></code></p>
    <p>ID da Sessão Novo: <code><?= $newId ?></code></p>
    <p style="color: green;">✓ ID regenerado com sucesso para prevenir ataques de hijacking!</p>
</body>
</html>