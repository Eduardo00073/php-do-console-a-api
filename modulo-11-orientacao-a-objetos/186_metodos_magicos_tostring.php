<?php
/**
 * Exercício 186 — Métodos Mágicos (__toString, __get, __set)
 *
 * @description Customiza o comportamento de conversão para string e acesso a propriedades.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    __toString, métodos mágicos
 */

class MouseGamer {
    public string $modelo;
    public int $dpi;

    public function __construct(string $modelo, int $dpi) {
        $this->modelo = $modelo;
        $this->dpi = $dpi;
    }

    public function __toString(): string {
        return "Mouse Gamer {$this->modelo} ({$this->dpi} DPI)";
    }
}

$mouse = new MouseGamer("Laser X", 3200);
echo "=== Informações do Periférico ===\n";
echo $mouse . "\n";