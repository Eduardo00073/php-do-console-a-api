<?php
/**
 * Exercício 119 — Tabela Dinâmica HTML com PHP
 *
 * @description Renderiza uma tabela de produtos com dados vindos de array.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 07 — HTML e PHP Web
 * @concepts    tables, foreach em HTML, formatadores
 */

$produtos = [
    ["id" => 1, "nome" => "Kit Arduino Uno R3", "categoria" => "Eletrônica", "preco" => 149.90, "estoque" => 12],
    ["id" => 2, "nome" => "Vara de Pesca Sougayilang", "categoria" => "Esporte", "preco" => 189.00, "estoque" => 5],
    ["id" => 3, "nome" => "Película Galaxy S26", "categoria" => "Acessórios", "preco" => 45.90, "estoque" => 20],
    ["id" => 4, "nome" => "Copo Térmico 473ml", "categoria" => "Utilidades", "preco" => 89.90, "estoque" => 8],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Inventário de Equipamentos</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #0056b3; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Catálogo de Equipamentos e Materiais</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['nome'] ?></td>
                    <td><?= $p['categoria'] ?></td>
                    <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                    <td><?= $p['estoque'] ?> un.</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>