<?php
/**
 * Exercício 123 — Menu de Navegação com Item Ativo
 *
 * @description Destaca o link correspondente à página atual dinamicamente.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    $_SERVER['SCRIPT_NAME'], lógica condicional CSS
 */

$paginaAtual = "projetos.php";

$menu = [
    "index.php" => "Início",
    "cursos.php" => "Cursos",
    "projetos.php" => "Projetos de Robótica",
    "contato.php" => "Contato"
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Navegação Dinâmica</title>
    <style>
        nav a { margin-right: 15px; text-decoration: none; padding: 5px 10px; color: #333; }
        nav a.ativo { background: #007bff; color: white; border-radius: 4px; }
    </style>
</head>
<body>
    <nav>
        <?php foreach ($menu as $url => $label): ?>
            <?php $classe = ($paginaAtual === $url) ? 'class="ativo"' : ''; ?>
            <a href="<?= $url ?>" <?= $classe ?>><?= $label ?></a>
        <?php endforeach; ?>
    </nav>
</body>
</html>