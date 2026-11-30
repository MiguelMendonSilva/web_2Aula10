<?php
session_start();
if(!isset($_SESSION['id'])){
    echo "Voce precisa fazer login.";
    echo "<br><a href='login.html'>Fazer login</a>";
    exit;
}
require('conexao.php');

$id_usuario = $_SESSION['id'];
$id_oferta = (int) $_POST['id_oferta'];
$comentario = $_POST['comentario'];

$comando = "INSERT INTO `comentarios` (`id_usuario`, `id_oferta`, `comentario`) VALUES (?, ?, ?)";
$stm = $conexao->prepare($comando);
$stm->execute([$id_usuario, $id_oferta, $comentario]);

echo "Comentario cadastrado com sucesso";
echo "<br><a href='oferta.php?id=$id_oferta'>Voltar para a oferta</a>";
?>
