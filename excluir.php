<?php
include("conexao.php");

if (!isset($_GET['id'])) {
    die("Chamado não especificado.");
}

$id = $_GET['id'];

$sql = "DELETE FROM chamados WHERE id=$id";

if ($conexao->query($sql) === TRUE) {
    echo "<script>
        alert('Chamado excluído com sucesso!');
        window.location.href='index.php';
    </script>";
} else {
    echo "Erro ao excluir chamado: ".$conexao->error;
}
?>
