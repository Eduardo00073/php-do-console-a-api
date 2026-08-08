<?php
/**
 * Exercício 068 — Filtrar Módulos do Sistema Escolar
 *
 * @description Usando array_filter para remover elementos por condição.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_filter, callback, arrow function
 */

$modulos = [
    ["nome" => "Lançar Notas",  "tipo" => "pedagógico"],
    ["nome" => "Frequência",    "tipo" => "pedagógico"],
    ["nome" => "Financeiro",    "tipo" => "administrativo"],
    ["nome" => "Relatórios",    "tipo" => "pedagógico"],
    ["nome" => "Folha Pgto",    "tipo" => "administrativo"],
];

echo "=== Módulos Disponíveis para Professor ===\n";

// Filtra apenas módulos pedagógicos
$pedagogicos = array_filter($modulos, fn($m) => $m['tipo'] === 'pedagógico');

foreach ($pedagogicos as $mod) {
    echo "✓ {$mod['nome']}\n";
}

echo "\nMódulos bloqueados (administrativos):\n";
$administrativos = array_filter($modulos, fn($m) => $m['tipo'] === 'administrativo');
foreach ($administrativos as $mod) {
    echo "✗ {$mod['nome']}\n";
}