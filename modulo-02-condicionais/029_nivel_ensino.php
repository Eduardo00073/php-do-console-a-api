<?php
/**
 * Exercício 029 — Roteamento de Nível de Ensino
 *
 * @description Identifica se o aluno está no Fundamental I, II ou Médio.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    comparação numérica, faixas, if encadeado
 */

$anoEscolar = 8; // 8º Ano

echo "=== Sistema Pedagógico ===\n";
echo "Ano escolar: {$anoEscolar}º Ano\n";

if ($anoEscolar >= 1 && $anoEscolar <= 5) {
    echo "Nível: Ensino Fundamental I\n";
    echo "Material: Atividades de alfabetização e raciocínio lógico\n";
    echo "Ferramenta: Scratch Jr.\n";
} elseif ($anoEscolar >= 6 && $anoEscolar <= 9) {
    echo "Nível: Ensino Fundamental II\n";
    echo "Material: Lógica de programação e robótica\n";
    echo "Ferramenta: Scratch 3 + Micro:bit\n";
} elseif ($anoEscolar >= 10 && $anoEscolar <= 12) {
    echo "Nível: Ensino Médio\n";
    echo "Material: Desenvolvimento web e Arduino\n";
    echo "Ferramenta: VS Code + Arduino IDE\n";
} else {
    echo "Ano escolar inválido.\n";
}