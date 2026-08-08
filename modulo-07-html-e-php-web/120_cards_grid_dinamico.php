<?php
/**
 * Exercício 120 — Grid de Cards Dinâmico
 *
 * @description Exibe uma lista de cursos no formato de cards com CSS Flexbox.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    CSS flexbox + PHP, layout dinâmico
 */

$cursos = [
    ["titulo" => "Lógica com Scratch", "nivel" => "Iniciante", "carga" => "40h", "cor" => "#ffab00"],
    ["titulo" => "Robótica com Micro:bit", "nivel" => "Intermediário", "carga" => "60h", "cor" => "#00e5ff"],
    ["titulo" => "Projetos com Arduino", "nivel" => "Avançado", "carga" => "80h", "cor" => "#76ff03"],
    ["titulo" => "PHP do Console à API", "nivel" => "Profissional", "carga" => "100h", "cor" => "#d500f9"],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cursos de Tecnologia</title>
    <style>
        body { font-family: sans-serif; background: #121212; color: white; padding: 20px; }
        .grid { display: flex; gap: 20px; flex-wrap: wrap; }
        .card { background: #1e1e1e; border-left: 5px solid; padding: 20px; width: 220px; border-radius: 6px; }
    </style>
</head>
<body>
    <h2>Cursos — Plataforma de Ensino</h2>
    <div class="grid">
        <?php foreach ($cursos as $c): ?>
            <div class="card" style="border-color: <?= $c['cor'] ?>;">
                <h3><?= $c['titulo'] ?></h3>
                <p>Nível: <?= $c['nivel'] ?></p>
                <p>Carga Horária: <?= $c['carga'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>