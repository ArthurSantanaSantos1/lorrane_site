<?php

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Método não permitido.'
    ]);

    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$objetivo = trim($_POST['objetivo'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');

$erros = [];

if (empty($nome)) {
    $erros[] = 'O campo Nome é obrigatório.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'Informe um e-mail válido.';
}

if (empty($objetivo)) {
    $erros[] = 'Selecione um objetivo.';
}

if (empty($mensagem)) {
    $erros[] = 'O campo Mensagem é obrigatório.';
}

if (!empty($erros)) {

    http_response_code(422);

    echo json_encode([
        'status' => 'erro',
        'erros' => $erros
    ]);

    exit;
}

/* ======================================================
   SUPABASE
====================================================== */

$supabaseUrl = 'https://dmjecwqartucnyepxlhf.supabase.co/rest/v1/contatos';

/*
 nao esquece a chave né victoria acorda fia
*/
$apiKey = 'sb_publishable_ElY_YS4Nnpru3-FiyAoxug_6IYlSUR3';

$dados = [
    'nome' => $nome,
    'email' => $email,
    'telefone' => $telefone,
    'objetivo' => $objetivo,
    'mensagem' => $mensagem
];

$ch = curl_init($supabaseUrl);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'apikey: ' . $apiKey,
    'Authorization: Bearer ' . $apiKey,
    'Content-Type: application/json',
    'Prefer: return=representation'
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));

$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

/* ======================================================
   RESPOSTA
====================================================== */

if ($httpCode === 201) {

    http_response_code(200);

    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => "Obrigada, $nome! Sua mensagem foi enviada com sucesso."
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro ao salvar no banco.',
        'debug' => $response
    ]);
}