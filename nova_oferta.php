<?php
session_start();
if(!isset($_SESSION['id'])){
    echo "Voce precisa fazer login.";
    echo "<br><a href='login.html'>Fazer login</a>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova oferta</title>
</head>
<body>
    <form action="salva_oferta.php" method="post" enctype="multipart/form-data">
        <label>Nome da Oferta: </label>
        <input type="text" name="nome" required><br><br>
        <label>Descrição: </label>
        <input type="text" name="desc" required><br><br>
        <label>Foto: </label>
        <input type="file" name="foto" accept="image/*" required><br><br>
        <label>Link: </label>
        <input type="text" name="link" required><br><br>
        <label>Valor: </label>
        <input type="number" name="valor" min="0" step="0.01" required><br><br>
        <button type="submit">Cadastrar oferta</button>
    </form>
    <br><a href="ofertas.php">Ver ofertas</a>
    <br><a href="sair.php">Sair</a>
</body>
</html>
