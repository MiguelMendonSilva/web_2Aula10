<?php
session_start();
session_destroy();
echo "Voce saiu do sistema.";
echo "<br><a href='login.html'>Voltar para o login</a>";
?>
