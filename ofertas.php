<?php
session_start();
require('conexao.php');

if(isset($_SESSION['id'])){
    echo "<a href='nova_oferta.php'>Nova oferta</a> | ";
    echo "<a href='sair.php'>Sair</a>";
} else{
    echo "<a href='login.html'>Entrar</a> | ";
    echo "<a href='pratica1.html'>Cadastrar usuario</a>";
}

echo "<h1>Ofertas</h1>";
$comando = "SELECT `id`, `foto`, `valor` FROM `ofertas` ORDER BY `id` DESC";
$stm = $conexao->prepare($comando);
$stm->execute();

while($resultado = $stm->fetch(PDO::FETCH_ASSOC)){
    $id = $resultado['id'];
    $foto = htmlspecialchars($resultado['foto']);
    echo "<a href='oferta.php?id=$id'><img src='$foto' height='100px'></a>";
    echo "<br><h2>R$ " . $resultado['valor'] . "</h2><br>";
}

$conexao = null;
?>
