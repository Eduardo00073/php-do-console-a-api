<?php
/**
 * Exercício 131 — Conversor de Medidas de Pesca via GET
 *
 * @description Recebe parâmetros de formulário enviado com método GET.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    $_GET, isset, floatval, formulário GET
 */
$metros = isset($_GET['tamanho_m']) ? floatval($_GET['tamanho_m']) : null;
$centimetros = $metros ? $metros * 100 : null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Conversor Pesca GET</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Conversor de Medidas — Vara Sougayilang</h2>
    <form method="GET" action="">
        <label>Tamanho em Metros:</label>
        <input type="number" step="0.1" name="tamanho_m" value="<?= $metros ?>" required>
        <button type="submit">Calcular em CM</button>
    </form>

    <?php if ($centimetros !== null): ?>
        <p style="color: blue; font-size: 1.2em;">
            Uma vara de <strong><?= $metros ?>m</strong> equivale a <strong><?= $centimetros ?>cm</strong>.
        </p>
    <?php endif; ?>
</body>
</html>