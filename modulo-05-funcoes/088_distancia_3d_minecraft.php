<?php
/**
 * Exercício 088 — Distância 3D no Minecraft
 *
 * @description Calcula distância euclidiana tridimensional.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    sqrt, pow, fórmula 3D, parâmetros múltiplos
 */

function distancia3D($x1, $y1, $z1, $x2, $y2, $z2) {
    return round(sqrt(
        pow($x2 - $x1, 2) + 
        pow($y2 - $y1, 2) + 
        pow($z2 - $z1, 2)
    ), 2);
}

function avaliarPerigo($distancia) {
    if ($distancia < 5) return "🔴 PERIGO! Creeper muito perto!";
    if ($distancia < 15) return "🟡 Cuidado, mob detectado nas proximidades.";
    return "🟢 Área segura.";
}

echo "=== Radar de Mobs — Minecraft Education ===\n";

$jogadorPos  = [100, 64, 200];
$creeperPos  = [110, 64, 210];
$skeletonPos = [150, 70, 250];

$distCreeper = distancia3D(...$jogadorPos, ...$creeperPos);
$distSkeleton = distancia3D(...$jogadorPos, ...$skeletonPos);

echo "Creeper: {$distCreeper} blocos — " . avaliarPerigo($distCreeper) . "\n";
echo "Skeleton: {$distSkeleton} blocos — " . avaliarPerigo($distSkeleton) . "\n";