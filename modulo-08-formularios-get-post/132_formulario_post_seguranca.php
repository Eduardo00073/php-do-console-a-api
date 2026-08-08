<?php
/**
 * Exercício 132 — Consulta de Plantão via POST
 *
 * @description Recebe dados sigilosos/sensíveis via formulário POST.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    $_POST, $_SERVER['REQUEST_METHOD'], htmlspecialchars
 */
$matricula = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['matricula'])) {
    $matricula = htmlspecialchars($_POST['matricula']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Consulta de Escala POST</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Consulta de Plantão Noturno (12x36)</h2>
    <form method="POST" action="">
        <label>Matrícula do Servidor:</label>
        <input type="text" name="matricula" placeholder="Ex: SP-9982" required>
        <button type="submit">Consultar Escala</button>
    </form>

    <?php if ($matricula): ?>
        <div style="background: #e9ecef; padding: 15px; margin-top: 20px; border-radius: 5px;">
            <p><strong>Servidor Matrícula:</strong> <?= $matricula ?></p>
            <p><strong>Escala Atual:</strong> Plantão Noturno Ativo (19h às 07h)</p>
        </div>
    <?php endif; ?>
</body>
</html>