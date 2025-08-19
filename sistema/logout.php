<?php 
@session_start();
session_unset(); // Remove todas as variáveis de sessão
@session_destroy();
echo "<script>window.location='login.php'</script>";
exit();
 ?>