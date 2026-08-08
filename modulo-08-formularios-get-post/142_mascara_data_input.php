<?php
/**
 * Exercício 142 — Formulário de Agendamento com Date Input
 *
 * @description Processa datas vindas de inputs tipo date e converte para padrão BR.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 08 — Formulários GET/POST
 * @concepts    input type="date", strtotime, date format
 */
$dataFormatada = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawDate = $_POST['data_agendada'] ?? '';
    if (!empty($rawDate)) {
        $dataFormatada = date("d/m/Y", strtotime($rawDate));
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Agendamento Laboratório</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Reserva do Lab de Robótica</h2>
    <form method="POST">
        <label>Data da Aula:</label>
        <input type="date" name="data_agendada" required>
        <button type="submit">Reservar</button>
    </form>

    <?php if ($dataFormatada): ?>
        <p style="color: green;">Laboratório reservado com sucesso para a data: <strong><?= $dataFormatada ?></strong></p>
    <?php endif; ?>
</body>
</html>