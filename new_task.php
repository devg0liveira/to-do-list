<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="save_new_task.php" method="post">
        <label for="task">Nova Tarefa:</label>
        <input type="text" id="task" name="task" required>
        <br>
        <label for="descricao">O que precisa  ser feito:<br></label>
        <textarea name="descricao" id="descricao"></textarea>
        <br>
        <label for="status">Status</label>
        <select name="status" id="status">
            <option value="pendente">Pendente</option>
            <option value="em andamento">Em Andamento</option>
            <option value="concluido">Concluído</option>
        </select>
        <br>
        <label for="prioridade"></label>
        <select name="prioridade" id="prioridade">
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select>
            
        <button type="submit">Salvar Tarefa</button>

    </form>
    
</body>
</html>