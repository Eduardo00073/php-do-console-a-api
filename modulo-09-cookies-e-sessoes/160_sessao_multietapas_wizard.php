<?php
/**
 * Exercício 160 — Formulário Multi-etapas com Sessão (Wizard)
 *
 * @description Guarda dados de passos anteriores de um formulário em $_SESSION.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 09 — Cookies e Sessões
 * @concepts    form wizard, $_SESSION para acumular passos
 */
session_start();
$passo = intval($_GET['step'] ?? 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($passo === 1) {
        $_SESSION['wizard']['nome'] = $_POST['nome'] ?? '';
        header("Location: ?step=2");
        exit;
    } elseif ($passo === 2) {
        $_SESSION['wizard']['projeto'] = $_POST['projeto'] ?? '';
        header("Location: ?step=3");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Wizard de Inscrição</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Inscrição na Feira de Robótica — Etapa <?= $passo ?> de 3</h2>

    <?php if ($passo === 1): ?>
        <form method="POST">
            <p><label>Nome do Aluno:</label><br><input type="text" name="nome" required></p>
            <button type="submit">Avançar para Etapa 2 »</button>
        </form>
    <?php elseif ($passo === 2): ?>
        <form method="POST">
            <p><label>Nome do Projeto de Robótica:</label><br><input type="text" name="projeto" required></p>
            <button type="submit">Avançar para Etapa 3 »</button>
        </form>
    <?php else: ?>
        <h3>Resumo da Inscrição:</h3>
        <p><strong>Aluno:</strong> <?= $_SESSION['wizard']['nome'] ?? '' ?></p>
        <p><strong>Projeto:</strong> <?= $_SESSION['wizard']['projeto'] ?? '' ?></p>
        <p style="color: green;">✓ Inscrição Finalizada com Sucesso!</p>
        <?php unset($_SESSION['wizard']); ?>
    <?php endif; ?>
</body>
</html>