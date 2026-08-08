<?php
/**
 * Exercício 137 — Pesquisa de Satisfação com Radio Buttons
 *
 * @description Processa respostas exclusivas de botões de rádio.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    radio buttons, valor único
 */
$nota = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nota = $_POST['satisfacao'] ?? 'Não avaliado';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Avaliação da Aula</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Pesquisa de Satisfação — Aula de Robótica</h2>
    <form method="POST">
        <p>Como você avalia a aula de hoje?</p>
        <label><input type="radio" name="satisfacao" value="Excelente" required> Excelente ⭐⭐⭐⭐⭐</label><br>
        <label><input type="radio" name="satisfacao" value="Boa"> Boa ⭐⭐⭐⭐</label><br>
        <label><input type="radio" name="satisfacao" value="Regular"> Regular ⭐⭐⭐</label><br>
        <label><input type="radio" name="satisfacao" value="Ruim"> Ruim ⭐⭐</label><br><br>
        <button type="submit">Enviar Avaliação</button>
    </form>

    <?php if ($nota): ?>
        <p style="color: green;">Obrigado pelo feedback! Avaliação recebida: <strong><?= htmlspecialchars($nota) ?></strong></p>
    <?php endif; ?>
</body>
</html>