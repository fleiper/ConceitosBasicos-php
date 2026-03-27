<?php
header('Content-Type: application/json');

$arquivo = 'dados.json'; //puxa os dados do "banco" json
$tarefas = json_decode(file_get_contents($arquivo), true);

//teste se o id existe e esta presente
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'ID obrigatório']);
    exit;
}

$dados = json_decode(file_get_contents("php://input"), true);

//sendo igual insira novos parametros de alteração para titulo e status
foreach ($tarefas as &$t) {
    if ($t['id'] == $_GET['id']) {
        if (isset($dados['titulo'])) $t['titulo'] = $dados['titulo'];
        if (isset($dados['status'])) $t['status'] = $dados['status'];

        file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
        echo json_encode($t);
        exit;
    }
}

http_response_code(400);
echo json_encode(['erro' => 'Não encontrada']);