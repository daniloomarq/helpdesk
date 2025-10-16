<?php
// Conectar ao banco
include("conexao.php");

// Buscar todos os chamados
$sql = "SELECT * FROM chamados ORDER BY data_abertura DESC";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk - Lista de Chamados</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        h1 {
            background-color: #007BFF;
            color: white;
            padding: 15px;
            margin: 0;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .novo {
            display: block;
            width: 200px;
            text-align: center;
            margin: 20px auto;
            background: #28a745;
            color: white;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .novo:hover {
            background: #218838;
        }
        a {
            text-decoration: none;
            color: #007BFF;
            margin-right: 10px;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Lista de Chamados</h1>

    <a class="novo" href="novo_chamado.php">+ Novo Chamado</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Descrição</th>
            <th>Prioridade</th>
            <th>Status</th>
            <th>Data de Abertura</th>
            <th>Ações</th>
        </tr>

        <?php
        if ($resultado->num_rows > 0) {
            while($linha = $resultado->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $linha['id']; ?></td>
                    <td><?php echo $linha['titulo']; ?></td>
                    <td><?php echo $linha['descricao']; ?></td>
                    <td><?php echo $linha['prioridade']; ?></td>
                    <td><?php echo $linha['status']; ?></td>
                    <td><?php echo $linha['data_abertura']; ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $linha['id']; ?>">Editar</a>
                        <a href="excluir.php?id=<?php echo $linha['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='7' style='text-align:center;'>Nenhum chamado encontrado.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
