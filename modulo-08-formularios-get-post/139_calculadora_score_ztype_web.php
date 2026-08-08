<?php
/**
 * Exercício 139 — Calculadora de Pontuação ZType Web
 *
 * @description Formulário para cálculo de score no ZType com feedback visual.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    cálculos interativos via POST, formatação de resultados
 */
$score = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $palavras = intval($_POST['palavras'] ?? 0);
    $erros = intval($_POST['erros'] ?? 0);
    $score = max(0, ($palavras * 10) - ($erros * 5));
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Score ZType</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Minigame ZType — Calculadora de Score</h2>
    <form method="POST">
        <p><label>Palavras Digitadas:</label><br><input type="number" name="palavras" required></p>
        <p><label>Erros Cometidos:</label><br><input type="number" name="erros" required></p>
        <button type="submit">Calcular Pontuação</button>
    </form>

    <?php if ($score !== null): ?>
        <h2>Pontuação Final: <span style="color: #d500f9;"><?= $score ?> pts</span></h2>
    <?php endif; ?>
</body>
</html>