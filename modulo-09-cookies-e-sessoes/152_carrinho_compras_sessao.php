<?php
/**
 * Exercício 152 — Carrinho de Compras Baseado em Sessão
 *
 * @description Adiciona e remove produtos em um carrinho armazenado na sessão.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    carrinho de compras em $_SESSION, manipulação de arrays na sessão
 */
session_start();

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if (isset($_POST['add_item'])) {
    $_SESSION['carrinho'][] = htmlspecialchars($_POST['add_item']);
}

if (isset($_GET['limpar'])) {
    $_SESSION['carrinho'] = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Carrinho Sessão</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Carrinho de Materiais de Robótica</h2>
    <form method="POST">
        <button type="submit" name="add_item" value="Kit Arduino Uno">Adicionar Arduino</button>
        <button type="submit" name="add_item" value="BBC Micro:bit">Adicionar Micro:bit</button>
        <button type="submit" name="add_item" value="Sensor Ultrassônico">Adicionar Sensor HC-SR04</button>
    </form>

    <h3>Itens no Carrinho (<?= count($_SESSION['carrinho']) ?>):</h3>
    <ul>
        <?php foreach ($_SESSION['carrinho'] as $item): ?>
            <li><?= $item ?></li>
        <?php endforeach; ?>
    </ul>

    <a href="?limpar=1">Esvaziar Carrinho</a>
</body>
</html>