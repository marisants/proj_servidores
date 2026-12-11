<?php
// 1. CONEXÃO COM O BANCO
require "conexao.php";

// Variáveis para controlar o modo de edição
$id_editar = null;
$titulo_editar = "";

// 2. PROCESSAR EXCLUSÃO (DELETE)
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = :id");
    $stmt->execute(['id' => $id]);
    header("Location: index.php");
    exit;
}

// 3. CAPTURAR DADOS PARA EDIÇÃO (UPDATE - PARTE 1)
if (isset($_GET['editar'])) {
    $id_editar = (int)$_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = :id");
    $stmt->execute(['id' => $id_editar]);
    $tarefa_editar = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($tarefa_editar) {
        $titulo_editar = $tarefa_editar['titulo'];
    }
}

// 4. PROCESSAR SALVAMENTO (CREATE OU UPDATE - PARTE 2)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["tarefa"] ?? "");
    $id = isset($_POST["id"]) ? (int)$_POST["id"] : null;

    if ($titulo !== "") {
        if ($id) {
            // Se já tem ID, atualiza (UPDATE)
            $stmt = $pdo->prepare("UPDATE tarefas SET titulo = :titulo WHERE id = :id");
            $stmt->execute(["titulo" => $titulo, "id" => $id]);
        } else {
            // Se não tem ID, insere novo (CREATE)
            $stmt = $pdo->prepare("INSERT INTO tarefas (titulo) VALUES (:titulo)");
            $stmt->execute(["titulo" => $titulo]);
        }
    }
    header("Location: index.php");
    exit;
}

// 5. LISTAR TODOS OS REGISTROS (READ)
$stmt = $pdo->query("SELECT id, titulo FROM tarefas ORDER BY id DESC");
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>CRUD Completo - Tarefas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        form { display: flex; gap: 8px; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        button { padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: bold; color: white; }
        .btn-add { background-color: #28a745; }
        .btn-save { background-color: #007bff; }
        .btn-cancel { background-color: #6c757d; text-decoration: none; padding: 10px 16px; border-radius: 4px; color: white; font-size: 14px; font-weight: bold; }
        ul { list-style: none; padding: 0; }
        li { padding: 12px; background-color: #f8f9fa; border: 1px solid #eee; margin-bottom: 8px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; }
        .acoes a { text-decoration: none; margin-left: 10px; font-size: 13px; font-weight: bold; }
        .link-editar { color: #007bff; }
        .link-excluir { color: #dc3545; }
    </style>
</head>
<body>

    <h2>Gerenciador de Tarefas (CRUD)</h2>

    <!-- O mesmo formulário muda visualmente se estiver Editando ou Inserindo -->
    <form action="index.php" method="POST">
        <?php if ($id_editar): ?>
            <!-- Campo oculto com o ID para o PHP saber que deve atualizar -->
            <input type="hidden" name="id" value="<?= $id_editar ?>">
            <input type="text" name="tarefa" value="<?= htmlspecialchars($titulo_editar, ENT_QUOTES, "UTF-8") ?>" required>
            <button type="submit" class="btn-save">Salvar</button>
            <a href="index.php" class="btn-cancel">Cancelar</a>
        <?php else: ?>
            <input type="text" name="tarefa" placeholder="Digite uma nova tarefa..." required>
            <button type="submit" class="btn-add">Adicionar</button>
        <?php  endif; ?>
    </form>

    <!-- Listagem com botões de Ação -->
    <ul>
        <?php if (empty($tarefas)): ?>
            <p style="color: #666; text-align: center;">Nenhuma tarefa encontrada.</p>
        <?php else: ?>
            <?php foreach ($tarefas as $tarefa): ?>
                <li>
                    <span><?= htmlspecialchars($tarefa["titulo"], ENT_QUOTES, "UTF-8"); ?></span>
                    <div class="acoes">
                        <a href="index.php?editar=<?= $tarefa['id'] ?>" class="link-editar">Editar</a>
                        <a href="index.php?excluir=<?= $tarefa['id'] ?>" class="link-excluir" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">Excluir</a>
                    </div>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>

</body>
</html>
