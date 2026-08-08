<?php
/**
 * Exercício 125 — Controles de Paginação em HTML
 *
 * @description Renderiza botões de navegação de páginas dinamicamente.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    paginação visual, lógica de links prev/next
 */

$paginaAtual = 3;
$totalPaginas = 8;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Paginação AVA</title>
    <style>
        .pagination a, .pagination span { padding: 8px 12px; margin: 2px; border: 1px solid #ccc; text-decoration: none; color: #333; }
        .pagination .active { background: #007bff; color: white; border-color: #007bff; }
    </style>
</head>
<body>
    <h2>Exercícios de PHP — Página <?= $paginaAtual ?> de <?= $totalPaginas ?></h2>
    <div class="pagination">
        <?php if ($paginaAtual > 1): ?>
            <a href="?pag=<?= $paginaAtual - 1 ?>">« Anterior</a>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $totalPaginas; $p++): ?>
            <?php if ($p == $paginaAtual): ?>
                <span class="active"><?= $p ?></span>
            <?php else: ?>
                <a href="?pag=<?= $p ?>"><?= $p ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($paginaAtual < $totalPaginas): ?>
            <a href="?pag=<?= $paginaAtual + 1 ?>">Próxima »</a>
        <?php endif; ?>
    </div>
</body>
</html>