<?php
/**
 * Exercício 071 — Pilha (Stack LIFO)
 *
 * @description Simula uma pilha (Last In, First Out) com arrays.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    pilha, array_push, array_pop, LIFO
 */

$pilhaLivros = [];

echo "=== Pilha de Livros — Mesa do Professor ===\n";

// Empilhando
array_push($pilhaLivros, "Algoritmos em PHP");
array_push($pilhaLivros, "Robótica Educacional");
array_push($pilhaLivros, "Arduino para Iniciantes");
array_push($pilhaLivros, "Pedagogia Digital");

echo "Pilha (base → topo): " . implode(" → ", $pilhaLivros) . "\n";

// Desempilhando (LIFO: último entra, primeiro sai)
echo "\nRetirando livros:\n";
while (!empty($pilhaLivros)) {
    $livro = array_pop($pilhaLivros);
    echo "  Retirado: {$livro}\n";
}
echo "Pilha vazia!\n";