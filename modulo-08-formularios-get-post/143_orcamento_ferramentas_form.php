<?php
/**
 * Exercício 143 — Orçamentador de Peças de Ferramentas
 *
 * @description Form para calcular orçamento dinâmico de ferramentas com quantidade.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    cálculo acumulado, arrays de formulário
 */
$total = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $catraca = intval($_POST['catraca'] ?? 0) * 46.00;
    $abracadeira = intval($_POST['abracadeira'] ?? 0) * 18.90;
    $alicate = intval($_POST['alicate'] ?? 0) * 55.00;
    $total = $catraca + $abracadeira + $alicate;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Orçamento de Kits</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Orçamento de Materiais para Oficina</h2>
    <form method="POST">
        <p>Kit Catraca (R$ 46,00): <input type="number" name="catraca" value="0" min="0"></p>
        <p>Abraçadeiras 100un (R$ 18,90): <input type="number" name="abracadeira" value="0" min="0"></p>
        <p>Alicate Crimp (R$ 55,00): <input type="number" name="alicate" value="0" min="0"></p>
        <button type="submit">Calcular Total</button>
    </form>

    <?php if ($total !== null): ?>
        <h3>Total do Orçamento: R$ <?= number_format($total, 2, ',', '.') ?></h3>
    <?php endif; ?>
</body>
</html>