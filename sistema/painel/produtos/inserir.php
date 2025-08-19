<?php
$tabela = 'products';
require_once("../../config/conexao.php");

$nome = $_POST['nome'];
$id = $_POST['id'];
$descricao = $_POST['descricao'];
$preco = str_replace(',', '.', $_POST['preco']);
$preco = (float)$preco;
$estoque = $_POST['estoque'];
$destaque = $_POST['destaque'];
$categoria = $_POST['categoria'];
$obs = $_POST['obs'];
$foto_atual = $_POST['foto_atual']; // Nome da imagem atual enviado pelo formulário
$foto = $foto_atual; // Definir a imagem padrão como a atual

// Função para redimensionar a imagem
function redimensionarImagem($imagemOrigem, $larguraFinal, $alturaFinal, $caminhoDestino) {
    list($larguraOrigem, $alturaOrigem, $tipoImagem) = getimagesize($imagemOrigem);

    // Cria uma nova imagem com as dimensões desejadas
    $imagemFinal = imagecreatetruecolor($larguraFinal, $alturaFinal);

    // Cria a imagem de origem de acordo com o tipo
    switch ($tipoImagem) {
        case IMAGETYPE_JPEG:
            $imagemOrigemResource = imagecreatefromjpeg($imagemOrigem);
            break;
        case IMAGETYPE_PNG:
            $imagemOrigemResource = imagecreatefrompng($imagemOrigem);
            imagealphablending($imagemFinal, false);
            imagesavealpha($imagemFinal, true);
            break;
        case IMAGETYPE_GIF:
            $imagemOrigemResource = imagecreatefromgif($imagemOrigem);
            break;
        default:
            echo "Formato de imagem não suportado.";
            exit;
    }

    // Redimensiona a imagem
    imagecopyresampled($imagemFinal, $imagemOrigemResource, 0, 0, 0, 0, $larguraFinal, $alturaFinal, $larguraOrigem, $alturaOrigem);

    // Salva a imagem final no caminho desejado
    switch ($tipoImagem) {
        case IMAGETYPE_JPEG:
            imagejpeg($imagemFinal, $caminhoDestino, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($imagemFinal, $caminhoDestino);
            break;
        case IMAGETYPE_GIF:
            imagegif($imagemFinal, $caminhoDestino);
            break;
    }

    // Libera memória
    imagedestroy($imagemFinal);
    imagedestroy($imagemOrigemResource);
}

// Verificar se uma nova imagem foi enviada
if (!empty($_FILES['principal']['name'])) {
    $extensao = pathinfo($_FILES['principal']['name'], PATHINFO_EXTENSION);
    $nome_unico = uniqid('produto_', true) . '.' . $extensao;
    $uploadDir = '../imagens/';
    $uploadFile = $uploadDir . basename($nome_unico);

    // Caminho temporário da imagem enviada
    $imagemTemporaria = $_FILES['principal']['tmp_name'];

    // Redimensiona a imagem para 300x300 pixels
    redimensionarImagem($imagemTemporaria, 960, 549, $uploadFile);

    $foto = $nome_unico;
}

// Inserir ou atualizar o produto
if ($id == "") {
    $query = $pdo->prepare("INSERT INTO $tabela SET nome = :nome, imagem = :imagem, descricao = :descricao, preco = :preco, estoque = :estoque, destaque = :destaque, categoria = :categoria, obs = :obs");
} else {
    $query = $pdo->prepare("UPDATE $tabela SET nome = :nome, imagem = :imagem, descricao = :descricao, preco = :preco, estoque = :estoque, destaque = :destaque, categoria = :categoria, obs = :obs WHERE id = :id");
    $query->bindValue(":id", $id);
}

$query->bindValue(":nome", $nome);
$query->bindValue(":imagem", $foto); // Atualiza com a nova imagem ou mantém a atual
$query->bindValue(":descricao", $descricao);
$query->bindValue(":preco", $preco);
$query->bindValue(":estoque", $estoque);
$query->bindValue(":destaque", $destaque);
$query->bindValue(":categoria", $categoria);
$query->bindValue(":obs", $obs);
$query->execute();

echo 'Salvo com Sucesso';
?>
