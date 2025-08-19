<?php
// Incluir o arquivo de configuração da conexão com o banco de dados
require_once '../config/conexao.php'; // Certifique-se de que o caminho está correto

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verificação dos dados recebidos
    if (empty($_POST['product_name']) || empty($_POST['product_description']) || empty($_POST['product_price']) || empty($_FILES['product_image'])) {
        echo json_encode(["status" => "error", "message" => "Todos os campos são obrigatórios."]);
        exit;
    }

    // Obter os dados do formulário
    $name = $_POST['product_name'];
    $description = $_POST['product_description'];
    $price = (float)$_POST['product_price'];

    // Validar e processar a imagem
    $image = $_FILES['product_image']['name'];
    $target_dir = 'uploads/';  // Diretório onde a imagem será salva

    // Gerar um nome único para a imagem
    $timestamp = time();  // Obtém o timestamp atual (segundos desde 1970)
    $image_name = uniqid() . "_" . $timestamp . "_" . basename($image);
    $target_file = $target_dir . $image_name;

    // Verificar se o arquivo é uma imagem real
    $check = getimagesize($_FILES['product_image']['tmp_name']);
    if ($check === false) {
        echo json_encode(["status" => "error", "message" => "O arquivo enviado não é uma imagem."]);
        exit;
    }

    // Verificar o tamanho da imagem (limite de 2MB)
    if ($_FILES['product_image']['size'] > 2000000) {
        echo json_encode(["status" => "error", "message" => "O arquivo é muito grande. O tamanho máximo permitido é 2MB."]);
        exit;
    }

    // Verificar a extensão do arquivo
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $file_extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    if (!in_array($file_extension, $allowed_extensions)) {
        echo json_encode(["status" => "error", "message" => "Apenas arquivos JPG, JPEG, PNG e GIF são permitidos."]);
        exit;
    }

    // Mover o arquivo para o diretório de uploads
    if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
        echo json_encode(["status" => "error", "message" => "Erro ao carregar a imagem."]);
        exit;
    }

    // Caminho da imagem relativo ao diretório público
    $image_url = 'sistema/painel/uploads/' . $image_name;  // Ajuste o caminho para o formato correto

    try {
        // Inserir os dados no banco de dados (usando prepared statement)
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $description);
        $stmt->bindParam(3, $price);
        $stmt->bindParam(4, $image_url);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Produto adicionado com sucesso!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Erro ao adicionar produto."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Erro ao inserir no banco de dados: " . $e->getMessage()]);
    }
}
?>
