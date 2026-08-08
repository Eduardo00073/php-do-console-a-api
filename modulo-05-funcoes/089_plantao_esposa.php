<?php
/**
 * Exercício 089 — Verificador de Plantão Noturno
 *
 * @description Função para verificar turno da Segurança Pública.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    condições com horas, lógica de plantão
 */

function verificarPlantao($hora, $escala = "12x36") {
    $noturno = ($hora >= 19 || $hora < 7);
    
    return [
        "hora"    => str_pad($hora, 2, "0", STR_PAD_LEFT) . ":00",
        "turno"   => $noturno ? "Noturno" : "Diurno",
        "escala"  => $escala,
        "emServ"  => $noturno,
    ];
}

echo "=== Escala de Plantão — Segurança Pública ===\n";

$horasTestar = [6, 8, 14, 19, 22, 2];

foreach ($horasTestar as $h) {
    $info = verificarPlantao($h);
    $status = $info['emServ'] ? "EM SERVIÇO" : "Fora de serviço";
    echo "{$info['hora']} — Turno {$info['turno']} ({$info['escala']}) — {$status}\n";
}