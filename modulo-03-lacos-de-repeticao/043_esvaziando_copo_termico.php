<?php
/**
 * Exercício 043 — Esvaziando o Copo Térmico
 *
 * @description Loop WHILE — repete enquanto a condição for verdadeira.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    while, decrementar dentro do loop
 */

$mlRestante = 400;
$goleMl     = 80;
$goles      = 0;

echo "=== Copo Térmico Branco ===\n";

while ($mlRestante > 0) {
    $goles++;
    $mlRestante -= $goleMl;
    if ($mlRestante < 0) $mlRestante = 0;
    echo "Gole {$goles}: {$mlRestante}ml restantes\n";
}

echo "Copo vazio após {$goles} goles. Hora de reabastecer!\n";