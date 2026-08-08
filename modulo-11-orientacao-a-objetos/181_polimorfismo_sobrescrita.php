<?php
/**
 * Exercício 181 — Polimorfismo e Sobrescrita de Métodos
 *
 * @description Altera o comportamento do método herdado da classe pai.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    polimorfismo, sobrescrita de métodos, parent::
 */

class Jogo {
    public function iniciar(): void {
        echo "Iniciando jogo genérico...\n";
    }
}

class MinecraftEducation extends Jogo {
    public function iniciar(): void {
        echo "Gerando terreno de blocos no servidor da escola (Minecraft)...\n";
    }
}

class ZType extends Jogo {
    public function iniciar(): void {
        echo "Carregando naves e palavras para teste de digitação (ZType)...\n";
    }
}

echo "=== Laboratório de Jogos ===\n";
$jogos = [new MinecraftEducation(), new ZType()];
foreach ($jogos as $j) {
    $j->iniciar();
}