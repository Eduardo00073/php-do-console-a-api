<?php
/**
 * Exercício 022 — Aprovação de Aluno no AVA
 *
 * @description Verifica se a nota do aluno é suficiente para aprovação.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    if/else, operador ternário
 */

$nomeAluno   = "Lucas Mendes";
$notaFinal   = 7.5;
$notaMinima  = 6.0;
$frequencia  = 78; // percentual
$freqMinima  = 75;

echo "=== Resultado Final — AVA Escola de Tecnologia ===\n";
echo "Aluno: {$nomeAluno}\n";
echo "Nota: {$notaFinal} | Frequência: {$frequencia}%\n";

if ($notaFinal >= $notaMinima && $frequencia >= $freqMinima) {
    echo "Situação: APROVADO ✓\n";
} elseif ($notaFinal >= $notaMinima && $frequencia < $freqMinima) {
    echo "Situação: REPROVADO POR FALTA ✗\n";
} else {
    echo "Situação: REPROVADO POR NOTA ✗\n";
}

// Ternário para uma mensagem extra:
$mensagem = ($notaFinal >= 9.0) ? "Parabéns, desempenho excepcional!" : "Continue se dedicando.";
echo $mensagem . "\n";