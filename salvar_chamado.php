<?php
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $prioridade = $_POST['prioridade'];

    $sql = "INSERT INTO chamados (titulo, descricao, prioridade) 
            VALUES ('$titulo', '$descricao', '$prioridade')";

    if ($conexao->query($sql) === TRUE) {
        echo "<script>
            alert('Chamado cadastrado com sucesso!');
            window.location.href = 'index.php';
        </script>";
    } else {
        echo "Erro ao cadastrar chamado: " . $conexao->error;
    }
}
?>
