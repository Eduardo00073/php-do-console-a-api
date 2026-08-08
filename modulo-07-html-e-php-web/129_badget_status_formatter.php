<?php
/**
 * Exercício 129 — Formatador de Badges de Status
 *
 * @description Função auxiliar para retornar tags HTML de badges estilizados.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    helper HTML, geração de componentes Inline
 */

function renderBadge($status) {
    $config = match(strtolower($status)) {
        'aprovado', 'ativo', 'concluído' => ['bg' => '#28a745', 'texto' => 'white'],
        'pendente', 'em andamento'        => ['bg' => '#ffc107', 'texto' => 'black'],
        'reprovado', 'inativo', 'cancelado' => ['bg' => '#dc3545', 'texto' => 'white'],
        default                           => ['bg' => '#6c757d', 'texto' => 'white'],
    };
    return "<span style='background:{$config['bg']}; color:{$config['texto']}; padding: 4px 8px; border-radius: 12px; font-size: 0.85em; font-family: sans-serif;'>".htmlspecialchars($status)."</span>";
}

$alunos = [
    ["nome" => "Gabriel", "status" => "Aprovado"],
    ["nome" => "Heloisa", "status" => "Em Andamento"],
    ["nome" => "Lucas", "status" => "Reprovado"],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Badges de Status</title></head>
<body style="padding: 20px;">
    <h2>Status dos Alunos</h2>
    <ul>
        <?php foreach ($alunos as $a): ?>
            <li style="margin-bottom: 10px;">
                <?= $a['nome'] ?> — <?= renderBadge($a['status']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>