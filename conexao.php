<?php
// Dados da conexão
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "helpdesk_db";

// Criar a conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Verificar se deu erro
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

// Se tudo certo, podemos deixar uma mensagem (só para testar)
echo "✅ Conexão bem-sucedida com o banco de dados!";
?>
