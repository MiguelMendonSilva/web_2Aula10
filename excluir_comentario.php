<?php
session_start();
if(!isset($_SESSION['id'])){
    echo "Voce precisa fazer login.";
    echo "<br><a href='login.html'>Fazer login</a>";
    exit;
}
require('conexao.php');

$id = $_POST['id'];
$id_usuario = $_SESSION['id'];

$comando = "SELECT * FROM `comentarios` WHERE `id` = ? AND `id_usuario` = ?";
$stm = $conexao->prepare($comando);
$stm->execute([$id, $id_usuario]);
$resultado = $stm->fetch(PDO::FETCH_ASSOC);

if($resultado){
    $comando = "DELETE FROM `comentarios` WHERE `id` = ? AND `id_usuario` = ?";
    $stm = $conexao->prepare($comando);
    $stm->execute([$id, $id_usuario]);
    $id_oferta = $resultado['id_oferta'];
    echo "Comentario excluido com sucesso";
    echo "<br><a href='oferta.php?id=$id_oferta'>Voltar para a oferta</a>";
} else{
    echo "Comentario nao encontrado ou sem permissao para excluir";
    echo "<br><a href='ofertas.php'>Voltar para ofertas</a>";
}
?>
