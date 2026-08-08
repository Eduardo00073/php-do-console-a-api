<?php
/**
 * Exercício 126 — Dashboard com Widgets Numéricos
 *
 * @description Renderiza indicadores em cartões estilo Dashboard administrativo.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    dashboard UI, widgets dinâmicos
 */

$kpis = [
    ["rotulo" => "Alunos Ativos", "valor" => "142", "icone" => "👨‍🎓", "cor" => "#28a745"],
    ["rotulo" => "Turmas Robótica", "valor" => "8", "icone" => "🤖", "cor" => "#17a2b8"],
    ["rotulo" => "Projetos Entregues", "valor" => "356", "icone" => "📁", "cor" => "#ffc107"],
    ["rotulo" => "Média de Engajamento", "valor" => "94%", "icone" => "⚡", "cor" => "#dc3545"],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Geral AVA</title>
    <style>
        .kpi-container { display: flex; gap: 15px; font-family: sans-serif; }
        .kpi-card { flex: 1; background: #fff; border: 1px solid #ddd; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .kpi-value { font-size: 2em; font-weight: bold; margin-top: 5px; }
    </style>
</head>
<body style="background: #f8f9fa; padding: 30px;">
    <h2>Resumo das Turmas — Escola de Tecnologia</h2>
    <div class="kpi-container">
        <?php foreach ($kpis as $k): ?>
            <div class="kpi-card">
                <div><?= $k['icone'] ?> <?= $k['rotulo'] ?></div>
                <div class="kpi-value" style="color: <?= $k['cor'] ?>;"><?= $k['valor'] ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>