<?php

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
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Lista de Tarefas</h1>
    <?php 
    foreach ($tarefas as $tarefa) {
    echo "<p>";
    echo "Tarefa: " . $tarefa['task'] . "<br>";
    echo "Prioridade: " . $tarefa['prioridade'] . "<br>";
    echo "Data: " . $tarefa['data'] . "<br>";
    echo "</p>";
}
    ?>
    <a href="new_task.php"> crie uma nova tarefa</a>
    
</body>
</html>