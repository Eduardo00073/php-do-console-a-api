<?php
/**
 * Exercício 037 — Classificação Detalhada de IMC
 *
 * @description Calcula IMC e retorna classificação detalhada da OMS.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    cálculos + condicionais, tabela de faixas
 */

$peso   = 82.0;
$altura = 1.78;
$imc    = round($peso / ($altura * $altura), 1);

echo "=== Classificação IMC (OMS) ===\n";
echo "Peso: {$peso}kg | Altura: {$altura}m | IMC: {$imc}\n";

if ($imc < 16) {
    echo "Classificação: Magreza Grau III (grave)\n";
} elseif ($imc < 17) {
    echo "Classificação: Magreza Grau II (moderada)\n";
} elseif ($imc < 18.5) {
    echo "Classificação: Magreza Grau I (leve)\n";
} elseif ($imc < 25) {
    echo "Classificação: Peso Normal ✓\n";
} elseif ($imc < 30) {
    echo "Classificação: Sobrepeso (pré-obesidade)\n";
} elseif ($imc < 35) {
    echo "Classificação: Obesidade Grau I\n";
} elseif ($imc < 40) {
    echo "Classificação: Obesidade Grau II\n";
} else {
    echo "Classificação: Obesidade Grau III (mórbida)\n";
}