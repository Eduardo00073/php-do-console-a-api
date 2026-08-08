<?php
/**
 * Exercício 112 — Cifra de César
 *
 * @description Criptografia clássica por deslocamento de caracteres.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    ord, chr, manipulação de caracteres, criptografia
 */

function cifraCesar($texto, $deslocamento) {
    $resultado = '';
    for ($i = 0; $i < strlen($texto); $i++) {
        $char = $texto[$i];
        if (ctype_alpha($char)) {
            $base = ctype_upper($char) ? ord('A') : ord('a');
            $resultado .= chr(($ord = ord($char) - $base + $deslocamento) >= 0 
                ? $base + ($ord % 26) 
                : $base + (26 + ($ord % 26)));
        } else {
            $resultado .= $char;
        }
    }
    return $resultado;
}

$mensagem = "Aula de robotica amanha";
$chave = 3;

$cifrado = cifraCesar($mensagem, $chave);
$decifrado = cifraCesar($cifrado, -$chave);

echo "=== Cifra de César ===\n";
echo "Original:  {$mensagem}\n";
echo "Cifrado:   {$cifrado}\n";
echo "Decifrado: {$decifrado}\n";