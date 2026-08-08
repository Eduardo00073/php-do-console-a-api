<?php
/**
 * Exercício 179 — Encapsulamento com Getters e Setters
 *
 * @description Protege atributos usando private e métodos de acesso.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    private, getters, setters, validação interna
 */

class ContaProfessor {
    private string $titular;
    private float $saldo = 0.0;

    public function __construct(string $titular) {
        $this->titular = $titular;
    }

    public function depositar(float $valor): void {
        if ($valor > 0) {
            $this->saldo += $valor;
        }
    }

    public function getSaldo(): float {
        return $this->saldo;
    }

    public function getTitular(): string {
        return $this->titular;
    }
}

$conta = new ContaProfessor("Eduardo Junior");
$conta->depositar(1500.50);

echo "=== Conta do Servidor ===\n";
echo "Titular: " . $conta->getTitular() . "\n";
echo "Saldo: R$ " . number_format($conta->getSaldo(), 2, ',', '.') . "\n";