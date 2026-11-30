<?php
require('conexao.php');

$nome = $_POST['nome'];
$email = $_POST['email'];
$senhaUsuario = $_POST['senha'];

$comando = "INSERT INTO `usuarios` (`nome`, `email`, `senha`) VALUES (?, ?, ?)";
$stm = $conexao->prepare($comando);
$stm->execute([$nome, $email, $senhaUsuario]);

if($stm->rowCount() > 0){
    echo "Dados Salvos com sucesso";
    echo "<br><a href='login.html'>Fazer login</a>";
} else{
    echo "Erro ao salvar dados";
}

$conexao = null;
?>
