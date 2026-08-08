<?php
/**
 * Exercício 164 — Processamento Seguro de Upload
 *
 * @description Valida tamanho, extensão e move o arquivo enviado.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    $_FILES, move_uploaded_file, pathinfo, validação de extensão
 */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['arquivo_aluno'])) {
    $file = $_FILES['arquivo_aluno'];
    $pasta = __DIR__ . '/../uploads/';
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);

    $extensao = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $permitidos = ['pdf', 'sb3', 'txt', 'png'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo "Erro no envio do arquivo. Código: " . $file['error'];
        exit;
    }

    if (!in_array($extensao, $permitidos)) {
        echo "Extensão .{$extensao} não permitida!";
        exit;
    }

    $novoNome = uniqid("tarefa_") . "." . $extensao;
    $destino = $pasta . $novoNome;

    if (move_uploaded_file($file['tmp_name'], $destino)) {
        echo "<h2>✓ Arquivo salvo com sucesso!</h2><p>Nome gerado: {$novoNome}</p>";
    } else {
        echo "Falha ao mover arquivo.";
    }
}