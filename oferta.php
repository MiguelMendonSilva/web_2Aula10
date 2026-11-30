<?php
session_start();
require('conexao.php');

$id = (int) $_GET['id'];
$comando = "SELECT * FROM `ofertas` WHERE `id` = ?";
$stm = $conexao->prepare($comando);
$stm->execute([$id]);
$resultado = $stm->fetch(PDO::FETCH_ASSOC);

if(!$resultado){
    echo "Oferta nao encontrada";
    echo "<br><a href='ofertas.php'>Voltar</a>";
    exit;
}

$id = $resultado['id'];
$nome = htmlspecialchars($resultado['nome']);
$desc = htmlspecialchars($resultado['descricao']);
$foto = htmlspecialchars($resultado['foto']);
$link = htmlspecialchars($resultado['link']);
$valor = $resultado['valor'];

echo "<a href='ofertas.php'>Voltar para ofertas</a>";
echo "<h1>$nome</h1>";
echo "<img src='$foto' height='200px'>";
echo "<p>Descricao: $desc</p>";
echo "<p>Valor: R$ $valor</p>";
echo "<p>Link: $link</p>";

if(isset($_SESSION['id']) && $_SESSION['id'] == $resultado['id_usuario']){
    echo "<form action='excluir_oferta.php' method='post'>
        <input type='hidden' name='id' value='$id'>
        <button type='submit'>Excluir oferta</button>
    </form>";
}

echo "<h2>Comentarios</h2>";
if(isset($_SESSION['id'])){
    echo "<form action='salva_comentario.php' method='post'>
        <input type='hidden' name='id_oferta' value='$id'>
        <textarea name='comentario' required></textarea><br>
        <button type='submit'>Comentar</button>
    </form>";
} else{
    echo "<a href='login.html'>Faca login para comentar</a>";
}

$comando = "SELECT comentarios.*, usuarios.nome FROM comentarios
            INNER JOIN usuarios ON comentarios.id_usuario = usuarios.id
            WHERE comentarios.id_oferta = ? ORDER BY comentarios.id DESC";
$stm = $conexao->prepare($comando);
$stm->execute([$id]);

while($comentario = $stm->fetch(PDO::FETCH_ASSOC)){
    $idComentario = $comentario['id'];
    echo "<hr>";
    echo "<b>" . htmlspecialchars($comentario['nome']) . "</b><br>";
    echo htmlspecialchars($comentario['comentario']);

    if(isset($_SESSION['id']) && $_SESSION['id'] == $comentario['id_usuario']){
        echo "<form action='excluir_comentario.php' method='post'>
            <input type='hidden' name='id' value='$idComentario'>
            <button type='submit'>Excluir comentario</button>
        </form>";
    }
}

$conexao = null;
?>
