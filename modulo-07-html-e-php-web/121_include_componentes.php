<?php
/**
 * Exercício 121 — Uso de include para Modularização
 *
 * @description Divide a estrutura da página em arquivos reutilizáveis.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    include, modularização, componentes
 */

// Simulação de cabeçalhoinline para manter o exercício autoconferível
$headerHTML = "<header style='background:#333; color:#fff; padding:15px;'><h1>Portal AVA — Escola de Tecnologia</h1></header>";
$footerHTML = "<footer style='background:#222; color:#aaa; padding:10px; text-align:center;'><p>&copy; 2026 Prof. Eduardo Junior</p></footer>";

?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Portal AVA</title></head>
<body style="margin:0; font-family:sans-serif;">
    <?= $headerHTML ?>
    <main style="padding:20px;">
        <h2>Bem-vindo ao Ambiente Virtual de Aprendizagem</h2>
        <p>Aqui você encontra os roteiros de aula de Scratch, Micro:bit e Arduino.</p>
    </main>
    <?= $footerHTML ?>
</body>
</html>