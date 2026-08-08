<?php
/**
 * Exercício 118 — Sintaxe Alternativa para Controle de Fluxo
 *
 * @description Uso de if/endif e foreach/endforeach dentro do HTML.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    if/endif, foreach/endforeach, templates limpos
 */

$alunos = ["Ana Beatriz", "Carlos Eduardo", "Gabriel Silva", "Heloisa Alcântara"];
$moduloAtivo = true;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Chamada AVA</title>
</head>
<body>
    <h2>Turma de Robótica — Escola de Tecnologia</h2>
    
    <?php if ($moduloAtivo): ?>
        <p style="color: green;">✓ Módulo ativo para lançamentos de frequência.</p>
        <ul>
            <?php foreach ($alunos as $aluno): ?>
                <li>Aluno: <?= $aluno ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p style="color: red;">✗ Módulo bloqueado pela coordenação.</p>
    <?php endif; ?>
</body>
</html>