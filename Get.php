<?php

header('Content-Type: application/json');

$tarefas = json_decode(file_get_contents('dados.json'), true); //puxa os dados do "banco" json

if (!$tarefas) { //se tarefa não for existente, traga erro
    http_response_code(400);
    echo json_encode(['erro' => 'JSON inválido']);
    exit;
}
//se o metodo http do servidor for get, veja se o id do json é igual ao da url, se sim retorne ele, se não erro não encontrado
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (isset($_GET['id'])) {
        foreach ($tarefas as $t) {
            if ($t['id'] == $_GET['id']) {
                echo json_encode($t);
                exit;
            }
        }

        http_response_code(400);
        echo json_encode(['erro' => 'Não encontrada']);
        exit;
    }
    //mostra tudo
    echo json_encode($tarefas);
}