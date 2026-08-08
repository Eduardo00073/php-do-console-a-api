<?php
/**
 * Exercício 117 — Sintaxe Curta do Echo (<?= ?>)
 *
 * @description Uso da tag curta <?= ?> para intercalar variáveis no HTML.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    short echo tag, legibilidade em templates
 */

$nomePlataforma = "BBC Micro:bit V2";
$statusConexao = true;
$temperatura = 28.5;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Telemetria Robô</title>
</head>
<body>
    <h2>Status do Dispositivo: <?= $nomePlataforma ?></h2>
    <ul>
        <li>Status: <?= $statusConexao ? "Conectado" : "Desconectado" ?></li>
        <li>Temperatura do Processador: <?= $temperatura ?> °C</li>
        <li>Timestamp: <?= time() ?></li>
    </ul>
</body>
</html>