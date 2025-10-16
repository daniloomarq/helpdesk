<?php
include("conexao.php");

// Verifica se o ID foi passado
if (!isset($_GET['id'])) {
    die("Chamado não especificado.");
}

$id = $_GET['id'];

// Buscar dados do chamado
$sql = "SELECT * FROM chamados WHERE id = $id";
$resultado = $conexao->query($sql);
if ($resultado->num_rows == 0) {
    die("Chamado não encontrado.");
}

$chamado = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Chamado</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; margin:0; padding:0; }
        h1 { background:#007BFF; color:white; padding:15px; margin:0; }
        form { background:white; width:400px; margin:40px auto; padding:20px; border-radius:8px; }
        input, textarea, select { width:100%; margin-bottom:10px; padding:8px; border-radius:5px; }
        button { background:#28a745; color:white; border:none; padding:10px; border-radius:5px; cursor:pointer; }
        button:hover { background:#218838; }
        a { display:block; text-align:center; margin-top:15px; text-decoration:none; color:#007BFF; }
    </style>
</head>
<body>
    <h1>Editar Chamado</h1>
    <form action="salvar_edicao.php" method="POST">
        <input type="hidden" name="id" value="<?= $chamado['id'] ?>">

        <label>Título:</label>
        <input type="text" name="titulo" value="<?= $chamado['titulo'] ?>" required>

        <label>Descrição:</label>
        <textarea name="descricao" rows="5" required><?= $chamado['descricao'] ?></textarea>

        <label>Prioridade:</label>
        <select name="prioridade">
            <option value="Baixa" <?= $chamado['prioridade']=='Baixa'?'selected':'' ?>>Baixa</option>
            <option value="Média" <?= $chamado['prioridade']=='Média'?'selected':'' ?>>Média</option>
            <option value="Alta" <?= $chamado['prioridade']=='Alta'?'selected':'' ?>>Alta</option>
        </select>

        <label>Status:</label>
        <select name="status">
            <option value="Aberto" <?= $chamado['status']=='Aberto'?'selected':'' ?>>Aberto</option>
            <option value="Em andamento" <?= $chamado['status']=='Em andamento'?'selected':'' ?>>Em andamento</option>
            <option value="Resolvido" <?= $chamado['status']=='Resolvido'?'selected':'' ?>>Resolvido</option>
        </select>

        <button type="submit">Salvar Alterações</button>
    </form>

    <a href="index.php">Voltar à Lista</a>
</body>
</html>
