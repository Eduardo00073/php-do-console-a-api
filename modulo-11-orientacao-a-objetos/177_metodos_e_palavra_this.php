<?php
/**
 * Exercício 177 — Métodos de Classe e a Palavra-chave $this
 *
 * @description Adiciona comportamentos (métodos) à classe.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    metodos, $this, comportamento de objetos
 */

class Motocicleta {
    public string $modelo;
    public int $kmAtual;

    public function rodar(int $km): void {
        $this->kmAtual += $km;
        echo "MT-03 rodou mais {$km}km. Odômetro: {$this->kmAtual}km.\n";
    }

    public function precisaTrocarOleo(): bool {
        return $this->kmAtual >= 15000;
    }
}

$moto = new Motocicleta();
$moto->modelo = "Yamaha MT-03";
$moto->kmAtual = 14800;

echo "=== Telemetria MT-03 ===\n";
$moto->rodar(300);

if ($moto->precisaTrocarOleo()) {
    echo "Alerta: Fazer troca de óleo imediatamente!\n";
}