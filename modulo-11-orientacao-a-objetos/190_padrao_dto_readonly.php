<?php
/**
 * Exercício 190 — Objeto de Transferência de Dados (DTO Readonly)
 *
 * @description Cria objetos imutáveis usando propriedades readonly (PHP 8.1+).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    readonly properties, DTO, imutabilidade
 */

class AlunoDTO {
    public function __construct(
        public readonly int $id,
        public readonly string $nome,
        public readonly string $turma
    ) {}
}

$dto = new AlunoDTO(101, "Gabriel Silva", "8ºA");
echo "=== DTO Imutável ===\n";
echo "ID: {$dto->id} | Nome: {$dto->nome} | Turma: {$dto->turma}\n";