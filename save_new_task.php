<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="index.php">voltar pra página inicial</a>
    <br>
</body>
</html>
<?php
$task = $_POST['task'];
$prioridade = $_POST['prioridade'];
$descricao = $_POST['descricao'];

if (!empty($task) && !empty($prioridade)) {
    // Os dois foram enviados e não estão vazios
} else {
    // Algum dos campos está vazio
}
$arquivo = "data/tasks.json";
if (file_exists($arquivo)) {
    $conteudo = file_get_contents($arquivo);
    $tarefas = json_decode($conteudo, true);

    if (!is_array($tarefas)) {
        $tarefas = [];
    }
} else {
    $tarefas = [];
}
$nova_tarefa = [
    'id' => uniqid(),
    'task' => $task,
    'prioridade' => $prioridade,
    descricao => $descricao,
    "data" => date("d/m/Y H:i:s")
];
$tarefas[] = $nova_tarefa;
file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
echo "Tarefa salva com sucesso!";

