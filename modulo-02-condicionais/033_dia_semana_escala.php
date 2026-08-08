<?php
/**
 * Exercício 033 — Verificação de Dia Útil / Fim de Semana
 *
 * @description Determina se hoje é dia de aula ou descanso.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    date(), switch, verificação de dia
 */

$diaSemana  = date("l"); // Monday, Tuesday...
$diaNumero  = (int) date("N"); // 1=Segunda, 7=Domingo

echo "=== Agenda da Semana ===\n";
echo "Hoje é: {$diaSemana}\n";

if ($diaNumero >= 1 && $diaNumero <= 5) {
    echo "Tipo: DIA ÚTIL\n";

    switch ($diaNumero) {
        case 1: echo "Atividade: Planejamento das aulas de robótica\n"; break;
        case 2: echo "Atividade: Aulas no Escola de Tecnologia\n"; break;
        case 3: echo "Atividade: Aulas + Estudos Fatec à noite\n"; break;
        case 4: echo "Atividade: Aulas + Manutenção dos kits\n"; break;
        case 5: echo "Atividade: Aulas + Revisão semanal\n"; break;
    }
} else {
    echo "Tipo: FIM DE SEMANA\n";
    echo "Atividade: Pesca no rio com a vara Sougayilang 🎣\n";
}