<?php
/**
 * Exercício 075 — Extrair Valores Únicos
 *
 * @description Remove duplicatas de um array.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_unique, array_values, limpeza de dados
 */

$chamada = ["Ana", "Pedro", "Ana", "Lucas", "Pedro", "Beatriz", "Lucas", "Ana"];

echo "=== Lista de Chamada (com duplicatas) ===\n";
echo "Original: " . implode(", ", $chamada) . " (" . count($chamada) . " registros)\n";

$unicos = array_values(array_unique($chamada));
echo "Únicos: " . implode(", ", $unicos) . " (" . count($unicos) . " alunos)\n";

// Quais eram duplicados?
$duplicados = array_diff_key($chamada, array_unique($chamada));
echo "Duplicados removidos: " . count($duplicados) . "\n";