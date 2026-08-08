<?php
/**
 * Exercício 133 — Calculadora de Autonomia MT-03 via Formulário
 *
 * @description Formulário interativo para cálculo de autonomia da motocicleta.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    validação de inputs numéricos, cálculos via POST
 */
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanque = floatval($_POST['tanque'] ?? 0);
    $consumo = floatval($_POST['consumo'] ?? 0);
    if ($tanque > 0 && $consumo > 0) {
        $resultado = $tanque * $consumo;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Calculadora MT-03</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Simulador de Autonomia — Yamaha MT-03</h2>
    <form method="POST">
        <p><label>Capacidade do Tanque (Litros):</label><br>
        <input type="number" step="0.5" name="tanque" value="14" required></p>
        <p><label>Consumo Médio (km/l):</label><br>
        <input type="number" step="0.1" name="consumo" value="22.5" required></p>
        <button type="submit">Calcular Autonomia</button>
    </form>

    <?php if ($resultado !== null): ?>
        <h3>Autonomia Estimada: <span style="color: green;"><?= $resultado ?> km</span></h3>
    <?php endif; ?>
</body>
</html>