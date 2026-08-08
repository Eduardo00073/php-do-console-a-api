<?php
/**
 * Exercício 128 — Linha do Tempo de Eventos (Timeline)
 *
 * @description Renderiza eventos em ordem cronológica com PHP e CSS.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    timeline UI, iteração visual de histórico
 */

$eventos = [
    ["data" => "2013", "titulo" => "Início na Carreira de Dev", "desc" => "Primeiros projetos comerciais."],
    ["data" => "2021", "titulo" => "Início na Docência", "desc" => "Aulas de Robótica e Programação."],
    ["data" => "2024", "titulo" => "Projetos de Robótica & OBI", "desc" => "Treinamento de alunos para olimpíadas."],
    ["data" => "2026", "titulo" => "Mestre & Repositório 200 Exercícios", "desc" => "Consolidação de materiais."],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Trajetória Profissional</title>
    <style>
        .timeline { border-left: 3px solid #007bff; padding-left: 20px; font-family: sans-serif; }
        .item { margin-bottom: 20px; position: relative; }
        .date { font-weight: bold; color: #007bff; }
    </style>
</head>
<body style="padding: 30px;">
    <h2>Linha do Tempo — Prof. Eduardo Junior</h2>
    <div class="timeline">
        <?php foreach ($eventos as $e): ?>
            <div class="item">
                <span class="date"><?= $e['data'] ?></span>
                <h4 style="margin: 5px 0;"><?= $e['titulo'] ?></h4>
                <p style="margin: 0; color: #666;"><?= $e['desc'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>