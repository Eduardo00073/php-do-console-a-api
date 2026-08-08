<?php
/**
 * Exercício 046 — Cronograma de Estudos com FOREACH
 *
 * @description FOREACH percorre cada elemento de um array sem usar índices.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    foreach, iteração de arrays
 */

$cronograma = [
    "Segunda"  => "Planejamento de Aulas",
    "Terça"    => "Robótica no Colégio + Scratch",
    "Quarta"   => "Robótica + Estudos de Programação",
    "Quinta"   => "Arduino + Manutenção dos kits",
    "Sexta"    => "Revisão + Preparação semanal",
    "Sábado"   => "Estudos de TI / Projetos pessoais",
    "Domingo"  => "Descanso / Pesca",
];

echo "=== Cronograma Semanal — Prof. Eduardo ===\n";

foreach ($cronograma as $dia => $atividade) {
    echo "{$dia}: {$atividade}\n";
}