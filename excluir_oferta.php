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

$comando = "SELECT * FROM `ofertas` WHERE `id` = ? AND `id_usuario` = ?";
$stm = $conexao->prepare($comando);
$stm->execute([$id, $id_usuario]);
$resultado = $stm->fetch(PDO::FETCH_ASSOC);

if($resultado){
    $comando = "DELETE FROM `comentarios` WHERE `id_oferta` = ?";
    $stm = $conexao->prepare($comando);
    $stm->execute([$id]);

    $comando = "DELETE FROM `ofertas` WHERE `id` = ? AND `id_usuario` = ?";
    $stm = $conexao->prepare($comando);
    $stm->execute([$id, $id_usuario]);
    echo "Oferta excluida com sucesso";
} else{
    echo "Oferta nao encontrada ou sem permissao para excluir";
}

echo "<br><a href='ofertas.php'>Voltar para ofertas</a>";
?>
