<?php
/**
 * Exercício 104 — Busca em Strings com strpos
 *
 * @description Encontra a posição de uma substring dentro de outra.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    strpos, str_contains (PHP 8), stripos
 */

$texto = "O Arduino Uno R3 é uma das placas mais usadas em projetos de robótica educacional.";

echo "=== Busca em Strings ===\n";

// strpos retorna a posição (ou false se não encontrar)
$pos = strpos($texto, "Arduino");
echo "Posição de 'Arduino': {$pos}\n";

// CUIDADO: usar === para comparar, pois posição 0 é falsy
if (strpos($texto, "robótica") !== false) {
    echo "Contém 'robótica': SIM\n";
}

// PHP 8: str_contains (mais legível)
echo "Contém 'Micro:bit'? " . (str_contains($texto, "Micro:bit") ? "Sim" : "Não") . "\n";
echo "Começa com 'O Arduino'? " . (str_starts_with($texto, "O Arduino") ? "Sim" : "Não") . "\n";
echo "Termina com 'educacional.'? " . (str_ends_with($texto, "educacional.") ? "Sim" : "Não") . "\n";