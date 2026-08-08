<?php
/**
 * Exercício 111 — Gerador de Slug Avançado
 *
 * @description Versão completa com transliteração de acentos.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    transliteração, preg_replace, URL-safe
 */

function slugify($texto, $separador = '-') {
    // Mapa de transliteração
    $mapa = [
        'à'=>'a','á'=>'a','â'=>'a','ã'=>'a','ä'=>'a','å'=>'a',
        'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e',
        'ì'=>'i','í'=>'i','î'=>'i','ï'=>'i',
        'ò'=>'o','ó'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
        'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u',
        'ç'=>'c','ñ'=>'n',
        'À'=>'A','Á'=>'A','Â'=>'A','Ã'=>'A',
        'É'=>'E','Ê'=>'E','Í'=>'I','Ó'=>'O','Ô'=>'O','Õ'=>'O',
        'Ú'=>'U','Ç'=>'C',
    ];
    
    $texto = strtr($texto, $mapa);
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]+/', $separador, $texto);
    $texto = trim($texto, $separador);
    return $texto;
}

echo "=== Slug Avançado ===\n";
$titulos = [
    "Programação para Crianças — Módulo 1",
    "Robótica com Micro:bit (Avançado)",
    "TCC: Educação & Tecnologia no Séc. XXI",
];
foreach ($titulos as $t) {
    echo "{$t}\n  → " . slugify($t) . "\n\n";
}