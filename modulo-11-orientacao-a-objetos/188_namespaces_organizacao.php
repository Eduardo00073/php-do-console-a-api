<?php
/**
 * Exercício 188 — Organização de Código com Namespaces
 *
 * @description Evita colisões de nomes de classes organizando em pacotes.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    namespace, use, organização de pacotes
 */

namespace ModuloRobotica;

class Microbit {
    public function info(): void {
        echo "Placa BBC Micro:bit do Namespace ModuloRobotica\n";
    }
}

$m = new \ModuloRobotica\Microbit();
$m->info();