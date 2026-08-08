<?php
/**
 * Exercício 172 — Sistema Customizado de Log de Erros
 *
 * @description Escreve mensagens de log estruturadas em arquivo .log.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    logs de erro, file_put_contents, formatação de logs
 */

function registrarLog($mensagem, $nivel = 'INFO') {
    $logFile = __DIR__ . '/sistema.log';
    $data = date("Y-m-d H:i:s");
    $linha = "[{$data}] [{$nivel}] {$mensagem}" . PHP_EOL;
    file_put_contents($logFile, $linha, FILE_APPEND);
}

registrarLog("Usuário Gabriel fez login no AVA.");
registrarLog("Falha ao carregar componente Micro:bit.", "WARN");
registrarLog("Erro de conexão com o sensor de temperatura.", "ERROR");

echo "=== Logs Registrados ===\n";
echo file_get_contents(__DIR__ . '/sistema.log');