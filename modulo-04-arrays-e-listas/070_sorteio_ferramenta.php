<?php
/**
 * Exercício 070 — Sorteio de Ferramenta do Dia
 *
 * @description Usa array_rand e shuffle para aleatoriedade.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_rand, shuffle, aleatoriedade
 */

$ferramentas = [
    "Alicate de Crimpagem",
    "Kit Catraca 46 peças",
    "Chaves Torx",
    "Ducha Higiênica",
    "Divisor de Torneira",
    "Abraçadeiras de Nylon"
];

echo "=== Ferramenta do Dia ===\n";

// array_rand retorna uma chave aleatória
$indice = array_rand($ferramentas);
echo "Usar hoje: {$ferramentas[$indice]}\n";

// Embaralhando a lista toda
shuffle($ferramentas);
echo "\nOrdem aleatória:\n";
foreach ($ferramentas as $i => $f) {
    echo ($i + 1) . ". {$f}\n";
}