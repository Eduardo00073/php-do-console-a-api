<?php
/**
 * Exercício 180 — Herança de Classes (extends)
 *
 * @description Reutiliza código de uma classe pai em classes filhas.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    extends, herança, reaproveitamento de código
 */

class Usuario {
    protected string $nome;
    protected string $email;

    public function __construct(string $nome, string $email) {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function getDados(): string {
        return "{$this->nome} ({$this->email})";
    }
}

class Professor extends Usuario {
    public string $disciplina = "Robótica";

    public function darAula(): void {
        echo "Prof. {$this->nome} está ministrando aula de {$this->disciplina}.\n";
    }
}

$prof = new Professor("Eduardo Junior", "eduardo@colegioxv.edu.br");
echo "=== Herança de Usuários ===\n";
echo $prof->getDados() . "\n";
$prof->darAula();