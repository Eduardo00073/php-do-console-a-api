<?php
/**
 * Exercício 107 — Validação de E-mail com Regex
 *
 * @description Validação robusta usando filter_var e regex.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    filter_var, FILTER_VALIDATE_EMAIL, regex avançada
 */

function validarEmail($email) {
    // PHP tem validação nativa via filter_var:
    $validoFilter = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    
    // Regex manual para comparação:
    $validoRegex = preg_match('/^[\w.+-]+@[\w-]+\.[\w.]+$/', $email);
    
    return [
        "email"  => $email,
        "filter" => $validoFilter,
        "regex"  => (bool) $validoRegex,
    ];
}

echo "=== Validador de E-mail ===\n";

$testes = [
    "prof.eduardo@colegioxv.edu.br",
    "gabriel@empresa.com",
    "invalido@",
    "aluno@escola",
    "heloisa.silva@fatec.sp.gov.br",
    "@semNome.com"
];

foreach ($testes as $email) {
    $r = validarEmail($email);
    $statusF = $r['filter'] ? "✓" : "✗";
    $statusR = $r['regex'] ? "✓" : "✗";
    echo "{$statusF} {$email}\n";
}