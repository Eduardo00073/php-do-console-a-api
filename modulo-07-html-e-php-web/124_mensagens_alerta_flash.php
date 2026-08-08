<?php
/**
 * Exercício 124 — Exibição de Caixas de Alerta (Flash Messages)
 *
 * @description Renderiza alertas baseados em parâmetros de estado.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    alertas CSS, tipos de resposta (sucesso, erro, aviso)
 */

$tipoAlerta = "sucesso"; // sucesso, erro, aviso
$mensagem = "Atividade de Scratch enviada com sucesso!";

$cores = [
    "sucesso" => ["bg" => "#d4edda", "texto" => "#155724", "borda" => "#c3e6cb"],
    "erro"    => ["bg" => "#f8d7da", "texto" => "#721c24", "borda" => "#f5c6cb"],
    "aviso"   => ["bg" => "#fff3cd", "texto" => "#856404", "borda" => "#ffeeba"],
];

$c = $cores[$tipoAlerta];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Notificação</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <div style="background: <?= $c['bg'] ?>; color: <?= $c['texto'] ?>; border: 1px solid <?= $c['borda'] ?>; padding: 15px; border-radius: 5px;">
        <strong>[<?= strtoupper($tipoAlerta) ?>]</strong> <?= $mensagem ?>
    </div>
</body>
</html>