<?php
/**
 * Exercício 072 — Fila (Queue FIFO)
 *
 * @description Simula uma fila (First In, First Out) com arrays.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    fila, array_push, array_shift, FIFO
 */

$filaImpressao = [];

echo "=== Fila de Impressão — Secretaria ===\n";

// Enfileirando documentos
array_push($filaImpressao, "Boletim 6ºA");
array_push($filaImpressao, "Prova 7ºB");
array_push($filaImpressao, "Certificado Robótica");
array_push($filaImpressao, "Relatório AVA");

echo "Fila atual: " . implode(" → ", $filaImpressao) . "\n";

// Processando (FIFO: primeiro entra, primeiro sai)
echo "\nImprimindo:\n";
while (!empty($filaImpressao)) {
    $doc = array_shift($filaImpressao);
    echo "  Impresso: {$doc}\n";
}
echo "Fila de impressão vazia!\n";