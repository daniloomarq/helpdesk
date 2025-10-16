<?php
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $prioridade = $_POST['prioridade'];
    $status = $_POST['status'];

    $sql = "UPDATE chamados 
            SET titulo='$titulo', descricao='$descricao', prioridade='$prioridade', status='$status' 
            WHERE id=$id";

    if ($conexao->query($sql) === TRUE) {
        echo "<script>
            alert('Chamado atualizado com sucesso!');
            window.location.href='index.php';
        </script>";
    } else {
        echo "Erro ao atualizar chamado: ".$conexao->error;
    }
}
?>
