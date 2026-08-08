<?php
/**
 * Exercício 165 — Upload de Múltiplos Arquivos em Lote
 *
 * @description Processa múltiplos arquivos enviados simultaneamente.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    $_FILES com array, loop em uploads múltiplos
 */
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['arquivos'])) {
    $total = count($_FILES['arquivos']['name']);
    $mensagem = "Recebidos {$total} arquivo(s) em lote.<br>";
    for ($i = 0; $i < $total; $i++) {
        $nome = $_FILES['arquivos']['name'][$i];
        $mensagem .= "- " . htmlspecialchars($nome) . "<br>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Upload Múltiplo</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Envio em Lote de Relatórios PDF</h2>
    <?= $mensagem ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="arquivos[]" multiple required><br><br>
        <button type="submit">Enviar Lote</button>
    </form>
</body>
</html>