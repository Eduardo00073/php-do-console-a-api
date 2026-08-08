<?php
/**
 * Exercício 085 — Criador de Slug para URL
 *
 * @description Transforma títulos em URLs amigáveis (slug).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    regex, strtolower, trim, preg_replace
 */

function criarSlug($titulo) {
    $slug = strtolower(trim($titulo));
    $slug = preg_replace('/[àáâãä]/', 'a', $slug);
    $slug = preg_replace('/[èéêë]/', 'e', $slug);
    $slug = preg_replace('/[ìíîï]/', 'i', $slug);
    $slug = preg_replace('/[òóôõö]/', 'o', $slug);
    $slug = preg_replace('/[ùúûü]/', 'u', $slug);
    $slug = preg_replace('/[ç]/', 'c', $slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

echo "=== Gerador de Slugs — Link in Bio ===\n";

$titulos = [
    "Meu Portfólio de Robótica",
    "Aula 03 - Arduino Básico!!!",
    "Programação para Crianças (Scratch)"
];

foreach ($titulos as $titulo) {
    echo "{$titulo}\n  → " . criarSlug($titulo) . "\n\n";
}