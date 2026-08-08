<?php
/**
 * Exercício 138 — Observações da Turma com Textarea
 *
 * @description Processa campos de texto multilinha prevenindo injeções de script.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    textarea, nl2br, sanitização de texto longo
 */
$observacao = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = $_POST['obs'] ?? '';
    $observacao = nl2br(htmlspecialchars($raw));
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Diário de Classe</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Anotações do Diário de Classe</h2>
    <form method="POST">
        <textarea name="obs" rows="5" cols="50" placeholder="Escreva sobre o desempenho da turma hoje..."></textarea><br><br>
        <button type="submit">Gravar Anotação</button>
    </form>

    <?php if ($observacao): ?>
        <h3>Registro Gravado:</h3>
        <div style="background: #f8f9fa; border-left: 4px solid #007bff; padding: 10px;">
            <?= $observacao ?>
        </div>
    <?php endif; ?>
</body>
</html>