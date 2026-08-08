<?php
/**
 * Exercício 116 — Introdução ao PHP com HTML5
 *
 * @description Mesclar lógica PHP com estrutura HTML5 semântica.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    HTML5, tag PHP <?php ?>, renderização no servidor
 */

$titulo = "Painel Acadêmico — Lógica & Web";
$curso = "Análise e Desenvolvimento de Sistemas";
$dataAtual = date("d/m/Y H:i:s");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= $titulo ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; color: #333; margin: 40px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #004085; }
    </style>
</head>
<body>
    <div class="card">
        <h1><?= $titulo ?></h1>
        <p><strong>Docente:</strong> Prof. Eduardo Junior Alcântara da Silva</p>
        <p><strong>Curso:</strong> <?= $curso ?></p>
        <p><strong>Acesso em:</strong> <?= $dataAtual ?></p>
        <hr>
        <p><em>Este HTML foi renderizado dinamicamente pelo PHP no servidor!</em></p>
    </div>
</body>
</html>