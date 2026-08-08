<?php
/**
 * Exercício 185 — Traits para Reutilização Horizontal
 *
 * @description Injeta métodos em classes sem usar herança vertical.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    trait, use, reuso de código horizontal
 */

trait Loggable {
    public function log(string $msg): void {
        echo "[LOG " . date("H:i:s") . "] {$msg}\n";
    }
}

class Robo {
    use Loggable;

    public function mover(): void {
        $this->log("Robô iniciou movimentação.");
    }
}

$r = new Robo();
$r->mover();