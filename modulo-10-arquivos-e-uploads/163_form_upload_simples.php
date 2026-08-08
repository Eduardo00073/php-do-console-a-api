<?php
/**
 * Exercício 163 — Formulário de Upload de Arquivos
 *
 * @description Formulário HTML estruturado com enctype="multipart/form-data".
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    enctype="multipart/form-data", input type="file"
 */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Envio de Atividades</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Envio de Tarefas — Escola de Tecnologia</h2>
    <form action="164_processando_upload.php" method="POST" enctype="multipart/form-data">
        <label>Selecione seu arquivo Scratch (.sb3) ou PDF:</label><br><br>
        <input type="file" name="arquivo_aluno" required><br><br>
        <button type="submit">Enviar Tarefa</button>
    </form>
</body>
</html>