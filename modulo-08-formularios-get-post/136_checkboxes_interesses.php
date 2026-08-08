<?php
/**
 * Exercício 136 — Processamento de Checkboxes (Array em Formulário)
 *
 * @description Captura seleções múltiplas enviadas por checkboxes com name="interesses[]".
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    checkboxes array, name="campo[]"
 */
$selecionados = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selecionados = $_POST['interesses'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Interesses em Robótica</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Quais tecnologias você quer aprender?</h2>
    <form method="POST">
        <p><label><input type="checkbox" name="interesses[]" value="Scratch"> Scratch 3.0</label></p>
        <p><label><input type="checkbox" name="interesses[]" value="Microbit"> BBC Micro:bit</label></p>
        <p><label><input type="checkbox" name="interesses[]" value="Arduino"> Arduino & Eletrônica</label></p>
        <p><label><input type="checkbox" name="interesses[]" value="PHP"> PHP & Web APIs</label></p>
        <button type="submit">Salvar Preferências</button>
    </form>

    <?php if (!empty($selecionados)): ?>
        <h3>Tecnologias Selecionadas:</h3>
        <ul>
            <?php foreach ($selecionados as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>