<?php
/**
 * Exercício 184 — Classes Abstratas (abstract)
 *
 * @description Classes que não podem ser instanciadas diretamente e servem de modelo.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    abstract class, métodos abstratos
 */

abstract class Equipamento {
    protected string $nome;

    public function __construct(string $nome) {
        $this->nome = $nome;
    }

    abstract public function testarFuncionamento(): bool;
}

class Cafeteira extends Equipamento {
    public function testarFuncionamento(): bool {
        echo "Esquentando água da Genio S Plus... OK!\n";
        return true;
    }
}

$c = new Cafeteira("Genio S Plus");
$c->testarFuncionamento();