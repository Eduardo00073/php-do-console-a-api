<?php
/**
 * Exercício 178 — Construtores e Destrutores (__construct / __destruct)
 *
 * @description Inicializa estados do objeto na criação com __construct.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    __construct, __destruct, inicialização de objetos
 */

class AlunoAVA {
    public string $nome;
    public string $turma;

    public function __construct(string $nome, string $turma) {
        $this->nome = $nome;
        $this->turma = $turma;
        echo "[CONSTRUTOR] Aluno {$this->nome} carregado no sistema.\n";
    }

    public function __destruct() {
        echo "[DESTRUTOR] Objeto do aluno {$this->nome} removido da memória.\n";
    }
}

echo "=== Gerenciamento de Memória ===\n";
$aluno1 = new AlunoAVA("Lucas Ferreira", "8ºB");
$aluno2 = new AlunoAVA("Beatriz Oliveira", "6ºA");