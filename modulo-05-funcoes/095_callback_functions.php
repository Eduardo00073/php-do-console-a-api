<?php
/**
 * Exercício 095 — Funções como Callback
 *
 * @description Passar funções como argumento para outras funções.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    callable, callback, funções de alta ordem
 */

function processarLista(array $itens, callable $funcao): array {
    $resultado = [];
    foreach ($itens as $item) {
        $resultado[] = $funcao($item);
    }
    return $resultado;
}

// Diferentes funções de processamento
$maiuscula = fn($s) => strtoupper($s);
$contarLetras = fn($s) => strlen($s);
$formatarEmail = fn($s) => strtolower($s) . "@colegioxv.edu.br";

$nomes = ["Ana", "Pedro", "Lucas"];

echo "=== Callbacks ===\n";
echo "Maiúsculas: " . implode(", ", processarLista($nomes, $maiuscula)) . "\n";
echo "Tamanhos: " . implode(", ", processarLista($nomes, $contarLetras)) . "\n";
echo "E-mails: " . implode(", ", processarLista($nomes, $formatarEmail)) . "\n";