<?php
/**
 * Exercício 115 — Compressão de String (Run-Length Encoding)
 *
 * @description Implementa RLE — comprime sequências repetidas.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    iteração caractere a caractere, algoritmo clássico
 */

function comprimir($texto) {
    $resultado = '';
    $tamanho = strlen($texto);
    $i = 0;
    
    while ($i < $tamanho) {
        $charAtual = $texto[$i];
        $contagem = 1;
        
        while ($i + $contagem < $tamanho && $texto[$i + $contagem] === $charAtual) {
            $contagem++;
        }
        
        $resultado .= $charAtual . ($contagem > 1 ? $contagem : '');
        $i += $contagem;
    }
    return $resultado;
}

function descomprimir($texto) {
    return preg_replace_callback('/([a-zA-Z])(\d+)/', function($m) {
        return str_repeat($m[1], $m[2]);
    }, $texto);
}

echo "=== Compressão RLE ===\n";

$textos = ["AAABBBCCDDDDDD", "ABCDEF", "AAAAAAA", "AABBCCDD"];

foreach ($textos as $t) {
    $comp = comprimir($t);
    $decomp = descomprimir($comp);
    $economia = strlen($t) - strlen($comp);
    echo "\"{$t}\" → \"{$comp}\" (economia: {$economia} chars) → \"{$decomp}\"\n";
}