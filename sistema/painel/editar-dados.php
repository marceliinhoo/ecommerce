<?php
// Conexão com o banco de dados
require_once("../config/conexao.php");

// Receber os dados enviados pelo formulário
$id = $_POST['id_usu'];
$nome = $_POST['nome_usu'];
$email = $_POST['email_usu'];
$senha = $_POST['senha_usu'];
$foto_atual = $_POST['foto_usu']; // Foto anterior enviada pelo formulário
;
// Validar os dados obrigatórios
if (empty($id) || empty($nome) || empty($email) || empty($senha)) {
    echo "Todos os campos devem ser preenchidos.";
    exit();
}

// Variável para nova foto (caso seja enviada)
$foto = $foto_atual;

// Se uma nova foto for enviada
if (!empty($_FILES['foto']['name'])) {
    // Gerar um nome único para a imagem
    $nome_img = date('Y-m-d-H-i-s') . '-' . $_FILES['foto']['name'];
    $nome_img = preg_replace('/[ :]+/', '-', $nome_img);

    $caminho = 'images/perfil/' . $nome_img;
    $imagem_temp = $_FILES['foto']['tmp_name'];

    // Verificar extensão do arquivo
    $ext = strtolower(pathinfo($nome_img, PATHINFO_EXTENSION));
    if (in_array($ext, ['png', 'jpg', 'jpeg', 'gif'])) {
        // Excluir a foto anterior, se não for a padrão
        if ($foto_atual != "sem-perfil.jpg" && file_exists('images/perfil/' . $foto_atual)) {
            unlink('images/perfil/' . $foto_atual);
        }

        // Mover a nova imagem para a pasta
        if (move_uploaded_file($imagem_temp, $caminho)) {
            $foto = $nome_img; // Atualiza o nome da foto para o novo
        } else {
            echo "Erro ao salvar a imagem. Tente novamente.";
            exit();
        }
    } else {
        echo "Extensão de imagem não permitida. Use png, jpg, jpeg ou gif.";
        exit();
    }
}

try {
    // Atualizar os dados no banco de dados
    $query = $pdo->prepare("UPDATE usuarios SET nome = :nome, email = :email, senha = :senha, foto = :foto WHERE id = :id");
    $query->bindValue(":nome", $nome);
    $query->bindValue(":email", $email);
    $query->bindValue(":senha", $senha);
    $query->bindValue(":foto", $foto);
    $query->bindValue(":id", $id);

    if ($query->execute()) {
        echo "Salvo com Sucesso";
    } else {
        echo "Erro ao salvar os dados.";
    }
} catch (PDOException $e) {
    echo "Erro no banco de dados: " . $e->getMessage();
}
?>
