<?php
/**
 * Exercício 170 — Download Forçado de Arquivos via HTTP Headers
 *
 * @description Envia um arquivo para download direto no navegador do usuário.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    header Content-Disposition, download de arquivos
 */

if (isset($_GET['download'])) {
    $conteudo = "Certificado de Conclusão de Robótica - Prof. Eduardo Junior";
    header('Content-Type: text/plain');
    header('Content-Disposition: attachment; filename="certificado_robotica.txt"');
    echo $conteudo;
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Download Certificado</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Download de Documentos AVA</h2>
    <a href="?download=1"><button>Baixar Certificado em TXT</button></a>
</body>
</html>