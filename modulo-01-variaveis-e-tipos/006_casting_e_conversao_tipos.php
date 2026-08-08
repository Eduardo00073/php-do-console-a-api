<?php
/**
 * Exercício 006 — Casting e Conversão de Tipos
 *
 * @description Como o PHP converte tipos e como forçar conversões.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    (int), (float), (string), (bool), intval, floatval, settype
 */

// O PHP faz conversão automática (type juggling):
$resultado = "10" + 5; // string "10" vira int automaticamente
echo "Auto: '10' + 5 = {$resultado}\n"; // 15

// Casting explícito (forçado):
$textoNumero = "42.7 graus";
$inteiro     = (int) $textoNumero;    // Pega só a parte inteira: 42
$decimal     = (float) $textoNumero;  // Pega o número com decimal: 42.7
$comoString  = (string) 2026;         // Transforma int em string: "2026"
$comoBool    = (bool) "";             // String vazia = false

echo "int:    {$inteiro}\n";
echo "float:  {$decimal}\n";
echo "string: {$comoString}\n";
echo "bool:   " . ($comoBool ? "true" : "false") . "\n";

// Funções auxiliares:
echo "intval('15km'): " . intval("15km") . "\n"; // 15
echo "floatval('3.14pi'): " . floatval("3.14pi") . "\n"; // 3.14