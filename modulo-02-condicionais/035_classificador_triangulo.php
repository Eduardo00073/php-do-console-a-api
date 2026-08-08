<?php
/**
 * Exercício 035 — Classificador de Triângulos
 *
 * @description Verifica se 3 lados formam um triângulo e classifica o tipo.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    condições compostas, desigualdade triangular
 */

$ladoA = 5;
$ladoB = 5;
$ladoC = 8;

echo "=== Classificador de Triângulos — Aula de Geometria ===\n";
echo "Lados: {$ladoA}, {$ladoB}, {$ladoC}\n";

// Verifica desigualdade triangular
$ehTriangulo = ($ladoA + $ladoB > $ladoC)
            && ($ladoA + $ladoC > $ladoB)
            && ($ladoB + $ladoC > $ladoA);

if (!$ehTriangulo) {
    echo "Resultado: NÃO forma um triângulo válido.\n";
} elseif ($ladoA == $ladoB && $ladoB == $ladoC) {
    echo "Tipo: EQUILÁTERO (todos os lados iguais)\n";
} elseif ($ladoA == $ladoB || $ladoB == $ladoC || $ladoA == $ladoC) {
    echo "Tipo: ISÓSCELES (dois lados iguais)\n";
} else {
    echo "Tipo: ESCALENO (todos os lados diferentes)\n";
}