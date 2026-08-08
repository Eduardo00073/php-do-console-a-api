<?php
/**
 * Exercício 187 — Tratamento de Exceções (try/catch/throw)
 *
 * @description Captura e gerencia erros em tempo de execução com exceções.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    try, catch, throw Exception, finally
 */

function conectarSensor(bool $status): void {
    if (!$status) {
        throw new Exception("Falha na comunicação I2C com o Micro:bit.");
    }
    echo "Sensor conectado com sucesso!\n";
}

echo "=== Teste de Conexão ===\n";
try {
    conectarSensor(false);
} catch (Exception $e) {
    echo "ERRO CAPTURADO: " . $e->getMessage() . "\n";
} finally {
    echo "Encerrando diagnóstico de hardware.\n";
}