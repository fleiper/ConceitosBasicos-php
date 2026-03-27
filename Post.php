<?php
header('Content-Type: application/json');

$arquivo = 'dados.json'; //puxa os dados do "banco" json
$tarefas = json_decode(file_get_contents($arquivo), true);

$dados = json_decode(file_get_contents("php://input"), true);

if (!isset($dados['titulo'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Título obrigatório']);
    exit;
}

$novo = [ //variavel
    'id' => count($tarefas) + 1, //adiciona um em soma no id para criar um novo ID e por tabela uma nova tarefa
    'titulo' => $dados['titulo'], //da um titulo
    'status' => $dados['status'] ?? 'pendente' //da status e se não for inseridos será pendente
];

$tarefas[] = $novo; //puxa a varias de criação e insere na array de tarefas
file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));

http_response_code(201);
echo json_encode($novo);