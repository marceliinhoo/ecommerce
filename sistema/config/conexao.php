<?php
date_default_timezone_set('America/Sao_Paulo');
// Configuração do banco de dados
$servername = "localhost";  // Localhost, já que o XAMPP está rodando no seu computador
$username = "root";         // O usuário padrão do MySQL no XAMPP é "root"
$password = "";             // O MySQL no XAMPP não tem senha por padrão
$dbase_name = "arranjos";       // O nome do banco de dados que você criou

try {
    // Criar a conexão com o banco de dados usando PDO
    $pdo = new PDO("mysql:host=$servername;dbname=$dbase_name", $username, $password);

    // Configurar o modo de erro do PDO para exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
} catch (PDOException $e) {
    // Exibir mensagem de erro caso a conexão falhe
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}

//VARIAVEIS GLOBAIS DO SISTEMA

$nome_sistema = 'Strids Sports';
$email_adm = 'contato@stridssports.com.br';



//inserir registros na tabela config
$query = $pdo->query("SELECT * FROM config");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_reg = @count($res);
if ($total_reg == 0) {
	$pdo->query("INSERT INTO config SET nome_sistema = '$nome_sistema', email = '$email',  logo = 'logo.png', favicon = 'favicon.ico', whatssap = :whatssap, telefone = :telefone, cidade = :cidade, facebook = :facebook, instagram = :instagram, youtube = :youtube, linkedin = :linkedin ");
}


//VARIAVEIS DE CONFIGURAÇÕES DA TABELA CONFIG
$query = $pdo->query("SELECT * FROM config");
$res = $query->fetchAll(PDO::FETCH_ASSOC);

$nome_sistema = $res[0]['nome_sistema'];
$email = $res[0]['email'];
$telefone = $res[0]['telefone'];
$whatssap = $res[0]['whatssap'];
$endereco = $res[0]['endereco'];
$cidade = $res[0]['cidade'];
$logo = $res[0]['logo'];
$favicon = $res[0]['favicon'];
$facebook = @$res[0]['facebook'];
$youtube = @$res[0]['youtube'];
$instagram = @$res[0]['instagram'];
$linkedin = @$res[0]['linkedin'];



?>
