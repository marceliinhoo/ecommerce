<?php 
require_once("../config/conexao.php");

$nome = $_POST['nome_config'];
$whatssap = $_POST['whatssap'];
$telefone = $_POST['telefone'];
$email = $_POST['email_config'];
$endereco = $_POST['end_config'];
$cidade = $_POST['cidade_config'];
$logo = 'logo.png';
$favicon = 'favicon.ico';
$youtube = $_POST['youtube_config'];
$facebook = $_POST['facebook_config'];
$instagram = $_POST['instagram_config'];
$linkedin = $_POST['linkedin_config'];


// Verifica se o diretório existe, se não, cria-o
$caminhoPasta = '../images';
if (!is_dir($caminhoPasta)) {
    mkdir($caminhoPasta, 0777, true); // Cria o diretório com permissões completas
}

// Caminho do arquivo final
$caminho = $caminhoPasta . '/logo.png';

// Obtém o arquivo temporário enviado
$imagem_temp = @$_FILES['logo']['tmp_name']; 

if (@$_FILES['logo']['name'] != "") {
    // Verifica a extensão do arquivo
    $ext = pathinfo(@$_FILES['logo']['name'], PATHINFO_EXTENSION);   
    if ($ext == 'png') { 
        // Move o arquivo para o destino
        if (move_uploaded_file($imagem_temp, $caminho)) {
           
        } else {
            
        }
    } else {
        echo "Extensão da imagem para a Logo é somente *PNG.";
        exit();
    }
} else {
   
}



//SCRIPT PARA SUBIR FOTO NO SERVIDOR
$caminho = '../images/favicon.ico';
$imagem_temp = @$_FILES['favicon']['tmp_name']; 
if(@$_FILES['favicon']['name'] != ""){
$ext = pathinfo(@$_FILES['favicon']['name'], PATHINFO_EXTENSION);   
	if($ext == 'ico'){ 
		move_uploaded_file($imagem_temp, $caminho);
	}else{
		echo 'Extensão do ícone favicon é somente *ICO';
		exit();
	}
}


$query = $pdo->prepare("UPDATE config SET nome_sistema = :nome, telefone = :telefone, whatssap = :whatsapp, endereco = :endereco, logo = :logo, favicon = :favicon,  email = :email, cidade = :cidade, facebook = :facebook, instagram = :instagram, youtube = :youtube, linkedin = :linkedin ");

// Vinculando os valores corretamente
$query->bindValue(":nome", $nome);
$query->bindValue(":telefone", $telefone); // Telefone WhatsApp
$query->bindValue(":whatsapp", $whatssap); // Ou ajuste o nome se necessário
$query->bindValue(":endereco", $endereco);
$query->bindValue(":logo", $logo);
$query->bindValue(":favicon", $favicon);
$query->bindValue(":email", $email);
$query->bindValue(":cidade", $cidade);
$query->bindValue(":facebook", $facebook);
$query->bindValue(":instagram", $instagram);
$query->bindValue(":youtube", $youtube);
$query->bindValue(":linkedin", $linkedin);
$query->execute();

echo 'Salvo com Sucesso';

?>