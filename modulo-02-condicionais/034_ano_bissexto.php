<?php
/**
 * Exercício 034 — Verificador de Ano Bissexto
 *
 * @description Aplica a regra completa para saber se um ano é bissexto.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    operador &&, ||, regra de divisibilidade, lógica composta
 */

$ano = 2028;

// Regra: divisível por 4, EXCETO se for por 100 (a menos que também seja por 400)
$ehBissexto = ($ano % 4 == 0 && $ano % 100 != 0) || ($ano % 400 == 0);

echo "=== Verificador de Ano Bissexto ===\n";
echo "Ano: {$ano}\n";
echo "É bissexto? " . ($ehBissexto ? "SIM — Fevereiro terá 29 dias." : "NÃO — Fevereiro terá 28 dias.") . "\n";

// Testando vários anos (calendário escolar)
$anosTestar = [2024, 2025, 2026, 2028, 2100, 2400];
echo "\nVerificação em lote:\n";
foreach ($anosTestar as $a) {
    $resultado = ($a % 4 == 0 && $a % 100 != 0) || ($a % 400 == 0);
    echo "{$a}: " . ($resultado ? "Bissexto" : "Comum") . "\n";
}