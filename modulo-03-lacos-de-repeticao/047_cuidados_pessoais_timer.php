<?php
/**
 * Exercício 047 — Timer de Cuidados Pessoais
 *
 * @description Simulação de timer para rotina de cuidados.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    while com contagem, simulação de passagem de tempo
 */

$tempoClareadorMin = 15;
$tempoDecorridoMin = 0;
$intervaloAlerta   = 5;

echo "=== Timer — Gel Clareador Dental ===\n";
echo "Tempo recomendado: {$tempoClareadorMin} minutos\n";

while ($tempoDecorridoMin < $tempoClareadorMin) {
    $tempoDecorridoMin += $intervaloAlerta;
    $restante = $tempoClareadorMin - $tempoDecorridoMin;
    
    if ($restante > 0) {
        echo "⏱ {$tempoDecorridoMin}min transcorridos — faltam {$restante}min\n";
    } else {
        echo "⏱ {$tempoClareadorMin}min atingidos — pode retirar o gel!\n";
    }
}