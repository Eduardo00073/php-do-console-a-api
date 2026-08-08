<?php
/**
 * Exercício 200 — Mini API RESTful Completa em PHP Puro
 *
 * @description Ponto culminante do repositório: API completa sem banco de dados.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    API RESTful completa, roteamento básico, respostas JSON
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=utf-8");

$bancoEmArquivo = __DIR__ . '/banco_api.json';

if (!file_exists($bancoEmArquivo)) {
    file_put_contents($bancoEmArquivo, json_encode([
        ["id" => 1, "titulo" => "Aprender PHP CLI", "concluido" => true],
        ["id" => 2, "titulo" => "Construir 200 Exercícios", "concluido" => true],
        ["id" => 3, "titulo" => "Publicar no GitHub", "concluido" => false]
    ]));
}

$dados = json_decode(file_get_contents($bancoEmArquivo), true);
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET') {
    echo json_encode(["status" => 200, "data" => $dados]);
} elseif ($metodo === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $novo = [
        "id" => count($dados) + 1,
        "titulo" => $input['titulo'] ?? 'Nova Tarefa',
        "concluido" => false
    ];
    $dados[] = $novo;
    file_put_contents($bancoEmArquivo, json_encode($dados, JSON_PRETTY_PRINT));
    http_response_code(201);
    echo json_encode(["status" => 201, "mensagem" => "Tarefa criada com sucesso", "data" => $novo]);
} else {
    http_response_code(405);
    echo json_encode(["status" => 405, "erro" => "Método não permitido"]);
}