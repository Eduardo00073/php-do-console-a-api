<?php
/**
 * Exercício 042 — Gerando Avaliações do 1º ao 9º Ano
 *
 * @description Loop FOR clássico para iterar por todos os anos escolares.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    for crescente, concatenação em loop
 */

echo "=== Gerador de Avaliações — Escola de Tecnologia ===\n";

for ($ano = 1; $ano <= 9; $ano++) {
    $periodo = ($ano <= 5) ? "Fund. I" : "Fund. II";
    echo "Gerando prova do {$ano}º Ano ({$periodo})... OK\n";
}

echo "Total: 9 avaliações geradas.\n";