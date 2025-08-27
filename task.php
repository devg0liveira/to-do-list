<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $tarefas = json_decode(file_get_contents("data/tasks.json"), true);
    ?>
    </body>
    </html>