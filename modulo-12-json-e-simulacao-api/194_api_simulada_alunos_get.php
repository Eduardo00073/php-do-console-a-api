<?php
/**
 * Exercício 194 — API GET Alunos com Filtro
 *
 * @description Endpoint REST que aceita parâmetro GET para busca.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    API GET, filtragem JSON
 */

header('Content-Type: application/json');

$alunos = [
    ["id" => 1, "nome" => "Ana Silva", "turma" => "6ºA"],
    ["id" => 2, "nome" => "Lucas Ferreira", "turma" => "8ºB"],
    ["id" => 3, "nome" => "Beatriz Oliveira", "turma" => "6ºA"],
];

$turmaFiltro = $_GET['turma'] ?? null;

if ($turmaFiltro) {
    $alunos = array_values(array_filter($alunos, fn($a) => $a['turma'] === $turmaFiltro));
}

echo json_encode(["total" => count($alunos), "data" => $alunos]);