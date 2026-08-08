<?php
/**
 * Exercício 079 — Interseção de Arrays
 *
 * @description Encontra elementos em comum entre dois arrays.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_intersect, array_diff, comparação de conjuntos
 */

$robotica = ["Ana", "Pedro", "Lucas", "Beatriz", "João"];
$olimpiada = ["Lucas", "Maria", "Ana", "Carlos", "Beatriz"];

echo "=== Análise de Participação ===\n";

$emAmbos = array_intersect($robotica, $olimpiada);
$soRobotica = array_diff($robotica, $olimpiada);
$soOlimpiada = array_diff($olimpiada, $robotica);

echo "Nos dois: " . implode(", ", $emAmbos) . "\n";
echo "Só Robótica: " . implode(", ", $soRobotica) . "\n";
echo "Só Olimpíada: " . implode(", ", $soOlimpiada) . "\n";