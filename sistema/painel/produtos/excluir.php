<?php 
$tabela = 'products';
require_once("../../config/conexao.php");

$id = $_POST['id'];


$query = $pdo->query("SELECT * FROM $tabela where id = '$id'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_reg = @count($res);
$foto = $res[0]['imagem'];

if($foto != "sem-foto.png"){
	@unlink('../imagens'.$img_principal);
}


$pdo->query("DELETE FROM $tabela where id = '$id'");

echo 'Excluído com Sucesso';


?>