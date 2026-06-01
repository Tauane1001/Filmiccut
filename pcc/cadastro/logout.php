<?php
session_start();
session_destroy();
header('Location: http://localhost/pcc/TelaInicial/telaInicial.php');
exit;
?>