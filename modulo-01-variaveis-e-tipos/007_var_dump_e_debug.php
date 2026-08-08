<?php
/**
 * Exercício 007 — Depuração com var_dump e print_r
 *
 * @description Ferramentas essenciais para inspecionar variáveis no console.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    var_dump, print_r, gettype, is_int, is_string
 */

$nome      = "Arduino Uno R3";
$pinos     = 14;
$voltagem  = 5.0;
$ativo     = true;
$sensores  = ["temperatura", "ultrassônico", "LDR"];

echo "--- var_dump (mostra TIPO e VALOR) ---\n";
var_dump($nome);     // string(14) "Arduino Uno R3"
var_dump($pinos);    // int(14)
var_dump($voltagem); // float(5)
var_dump($ativo);    // bool(true)

echo "\n--- print_r (exibe arrays de forma legível) ---\n";
print_r($sensores);

echo "\n\n--- gettype (retorna o tipo como string) ---\n";
echo "Tipo de \$nome: " . gettype($nome) . "\n";
echo "Tipo de \$pinos: " . gettype($pinos) . "\n";

echo "\n--- Verificação de tipo ---\n";
echo "É inteiro? " . (is_int($pinos) ? "Sim" : "Não") . "\n";
echo "É string? " . (is_string($voltagem) ? "Sim" : "Não") . "\n";