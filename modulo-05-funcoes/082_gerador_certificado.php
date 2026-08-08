<?php
/**
 * Exercício 082 — Gerador de Certificados
 *
 * @description Função que monta um texto de certificado formatado.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    concatenação em função, date()
 */

function gerarCertificado($nomeAluno, $curso, $cargaHoraria) {
    $data = date("d/m/Y");
    $texto  = "══════════════════════════════════════════\n";
    $texto .= "           CERTIFICADO DE CONCLUSÃO\n";
    $texto .= "══════════════════════════════════════════\n";
    $texto .= "Certificamos que {$nomeAluno} concluiu\n";
    $texto .= "o curso de \"{$curso}\" com carga\n";
    $texto .= "horária de {$cargaHoraria} horas.\n\n";
    $texto .= "Data: {$data}\n";
    $texto .= "Prof. Eduardo Junior Alcântara da Silva\n";
    $texto .= "══════════════════════════════════════════\n";
    return $texto;
}

echo gerarCertificado("Maria Oliveira", "Lógica com Scratch", 40);
echo "\n";
echo gerarCertificado("João Silva", "Robótica com Micro:bit", 60);