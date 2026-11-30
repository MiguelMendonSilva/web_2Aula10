<?php
session_start();
if(!isset($_SESSION['id'])){
    echo "Voce precisa fazer login.";
    echo "<br><a href='login.html'>Fazer login</a>";
    exit;
}
require('conexao.php');

$nome_original = basename($_FILES['foto']['name']);
$nome_tmp = $_FILES['foto']['tmp_name'];
$extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));

if(!in_array($extensao, ['jpg', 'jpeg', 'png', 'gif', 'webp'])){
    echo "Selecione uma imagem";
    echo "<br><a href='nova_oferta.php'>Voltar</a>";
    exit;
}

$destino = "imagens/" . uniqid() . "." . $extensao;

if(!move_uploaded_file($nome_tmp, $destino)){
    echo "Erro ao salvar foto";
    echo "<br><a href='nova_oferta.php'>Voltar</a>";
    exit;
}

$id = $_SESSION['id'];
$nome = $_POST['nome'];
$desc = $_POST['desc'];
$foto = $destino;
$link = $_POST['link'];
$valor = $_POST['valor'];

$comando = "INSERT INTO `ofertas` (`id_usuario`, `nome`, `descricao`, `foto`, `link`, `valor`) VALUES (?, ?, ?, ?, ?, ?)";
$stm = $conexao->prepare($comando);
$stm->execute([$id, $nome, $desc, $foto, $link, $valor]);

if($stm->rowCount() > 0){
    echo "Oferta cadastrada com sucesso";
    echo "<br><a href='ofertas.php'>Ver ofertas</a>";
} else{
    echo "Erro ao salvar dados";
}

$conexao = null;
?>
