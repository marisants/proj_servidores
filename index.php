<?php

require "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["tarefa"] ?? "");

    if ($titulo !== "") {
        // Usa Prepared Statements para proteger contra invasões (SQL Injection)
        $stmt = $pdo->prepare("INSERT INTO tarefas (titulo) VALUES (:titulo)");
        $stmt->execute(["titulo" => $titulo]);
        
        // Recarrega a página para limpar o envio do formulário
        header("Location: index.php");
        exit;
    }
}

// 3. BUSCA AS TAREFAS: Pega tudo o que está salvo no MySQL para exibir na tela
$stmt = $pdo->query("SELECT id, titulo FROM tarefas ORDER BY id DESC");
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tarefas - PHP & MySQL</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        form { display: flex; gap: 8px; margin-bottom: 20px; }
        input { flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 8px 14px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #218838; }
        ul { list-style: none; padding: 0; }
        li { padding: 8px; background-color: #f8f9fa; border: 1px solid #eee; margin-bottom: 6px; border-radius: 4px; }
    </style>
</head>
<body>

    <h2>Minhas Tarefas</h2>

    <form action="index.php" method="POST">
        <input type="text" name="tarefa" placeholder="Digite uma nova tarefa..." required>
        <button type="submit">Adicionar</button>
    </form>

    <ul>
        <?php if (empty($tarefas)): ?>
            <p style="color: #666;">Nenhuma tarefa cadastrada ainda.</p>
        <?php else: ?>
            <?php foreach ($tarefas as $tarefa): ?>
                <li><?php echo htmlspecialchars($tarefa["titulo"], ENT_QUOTES, "UTF-8"); ?></li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>

</body>
</html>
