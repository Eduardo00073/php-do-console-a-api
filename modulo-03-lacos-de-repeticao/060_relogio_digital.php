<?php
/**
 * Exercício 060 — Simulador de Relógio Digital
 *
 * @description Gera todas as horas de um dia no formato HH:MM.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    loops aninhados, str_pad, formatação de tempo
 */

echo "=== Relógio Digital — 24 Horas ===\n";

for ($hora = 0; $hora < 24; $hora++) {
    for ($minuto = 0; $minuto < 60; $minuto += 15) {
        $h = str_pad($hora, 2, "0", STR_PAD_LEFT);
        $m = str_pad($minuto, 2, "0", STR_PAD_LEFT);
        echo "{$h}:{$m} ";
    }
    echo "\n";
}

echo "\nTotal de marcações (a cada 15min): " . (24 * 4) . "\n";