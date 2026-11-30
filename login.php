<?php
session_start();
require('conexao.php');

$senhaUsuario = $_POST['senha'];
$email = $_POST['email'];

$comando = "SELECT * FROM `usuarios` WHERE `email` = ? AND `senha` = ?";
$stm = $conexao->prepare($comando);
$stm->execute([$email, $senhaUsuario]);
$resultado = $stm->fetch(PDO::FETCH_ASSOC);

if($resultado){
    $_SESSION['id'] = $resultado['id'];
    $_SESSION['nome'] = $resultado['nome'];
    echo "Bem vindo " . htmlspecialchars($resultado['nome']);
    echo "<br><br><a href='nova_oferta.php'>Nova oferta</a>";
    echo "<br><a href='ofertas.php'>Ver ofertas</a>";
    echo "<br><a href='sair.php'>Sair</a>";
} else{
    echo "E-mail ou senha incorreto";
    echo "<br><a href='login.html'>Voltar</a>";
}

$conexao = null;
?>
