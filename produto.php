<?php
require 'sistema/config/conexao.php'; // Inclua sua conexão com o banco de dados

// Verifica se o ID do produto foi passado via GET
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        // Consulta segura para obter os detalhes do produto
        $sql = "SELECT id, imagem, nome, descricao, preco FROM products WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        $id = $product['id'];
        $imagem = $product['imagem'];
        $nome = $product['nome'];
        $descricao = $product['descricao'];
        $preco = $product['preco'] ?? 0; // Se não houver preço, atribui 0


        if (!$product) {
            echo "<p>Produto não encontrado!</p>";
            exit;
        }
    } catch (PDOException $e) {
        echo "<p>Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()) . "</p>";
        exit;
    }
} else {
    echo "<p>ID do produto inválido!</p>";
    exit;
}



// Gerar o link do WhatsApp
$whatsapp_link = "https://api.whatsapp.com/send/?phone=55$whatssap&text=" . urlencode("Olá, tenho interesse neste produto. ID: $id, Nome: $nome, Preço: R$ " . number_format($preco, 2, ',', '.')) . "&app_absent=0";
?>

<?php include('header.php'); ?>

<body>
    <div class="  espacamento"></div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <center>

                    <img src="./sistema/painel/imagens/<?php echo htmlspecialchars($product['imagem']); ?>" alt="<?php echo htmlspecialchars($product['nome']); ?>" style="width:300px;">
                </center>
            </div>
            <div class="col-md-6">
                <h1><?php echo htmlspecialchars($product['nome']); ?></h1>
                <p><?php echo htmlspecialchars($product['descricao']); ?></p>
                <p><strong>Preço:</strong> R$ <?php echo number_format($product['preco'], 2, ',', '.'); ?></p>
                <center>
                    <div class="pricebutton3">
                        <p class="text-dark fs-5 fw-bold mb-0">
                            R$ <?php echo number_format($product['preco'], 2, ',', '.'); ?>
                        </p>
                        <a style="color: #eee;" href="<?php echo $whatsapp_link ?>" target="_blank" class="btn border border-secondary rounded-pill">
                            <i class="fa fa-shopping-bag" style="color: #eee;"></i> Comprar
                        </a>
                    </div>
                </center>
            </div>
        </div>
    </div>

    <div class="fotos">
        <div class="container">
            <h3>Mais Imagens</h3>
            <div class="row">
                <?php
                try {
                    // Consulta segura para buscar imagens relacionadas ao produto
                    $sql_images = "SELECT foto FROM imagens_produtos WHERE id_produto = :id";
                    $stmt_images = $pdo->prepare($sql_images);
                    $stmt_images->bindParam(':id', $id, PDO::PARAM_INT);
                    $stmt_images->execute();
                    $images = $stmt_images->fetchAll(PDO::FETCH_ASSOC);

                    if (!empty($images)) {
                        foreach ($images as $image) {
                            echo '
                        <div class="col-md-3 mb-3">
                            <img src="./sistema/painel/imagens/detalhes-produtos/' . htmlspecialchars($image['foto']) . '" class="img-fluid img-thumbnail" alt="Imagem do produto">
                        </div>';
                        }
                    } else {
                        echo '<p>Nenhuma imagem adicional encontrada para este produto.</p>';
                    }
                } catch (PDOException $e) {
                    echo "<p>Erro ao buscar imagens adicionais: " . htmlspecialchars($e->getMessage()) . "</p>";
                }
                ?>
            </div>
        </div>
    </div>


    <?php include('footer.php'); ?>


</body>

</html>