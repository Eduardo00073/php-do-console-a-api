<?php
/**
 * Exercício 130 — Galeria de Imagens Dinâmica
 *
 * @description Exibe uma galeria de fotos de projetos de robótica.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    grid de mídia, atributos alt/src dinâmicos
 */

$fotos = [
    ["url" => "https://picsum.photos/300/200?random=1", "legenda" => "Robô Seguidor de Linha (Arduino)"],
    ["url" => "https://picsum.photos/300/200?random=2", "legenda" => "Display LED Micro:bit V2"],
    ["url" => "https://picsum.photos/300/200?random=3", "legenda" => "Carrinho Controlado por Bluetooth"],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Galeria de Projetos</title>
    <style>
        .gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; }
        .item { background: #fff; border: 1px solid #ccc; padding: 10px; border-radius: 6px; }
        .item img { width: 100%; height: auto; border-radius: 4px; }
    </style>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Galeria de Projetos de Robótica</h2>
    <div class="gallery">
        <?php foreach ($fotos as $f): ?>
            <div class="item">
                <img src="<?= $f['url'] ?>" alt="<?= htmlspecialchars($f['legenda']) ?>">
                <p style="text-align: center; font-weight: bold;"><?= $f['legenda'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>