<?php
// Iniciar a sessão (se necessário)
session_start();

// Incluir a conexão com o banco de dados
require_once 'sistema/config/conexao.php';


// Definir o número de produtos por página
$produtos_por_pagina = 12;

// Obter a página atual, se não existir, definir como 1
$pagina_atual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

// Calcular o índice inicial para a consulta
$inicio = ($pagina_atual - 1) * $produtos_por_pagina;

// Consulta SQL para pegar os produtos limitados para a página atual
$sql = "SELECT * FROM products LIMIT :inicio, :produtos_por_pagina";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$stmt->bindValue(':produtos_por_pagina', $produtos_por_pagina, PDO::PARAM_INT);
$stmt->execute();

// Obter os produtos
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Contar o total de produtos para a paginação
$sql_count = "SELECT COUNT(*) AS total FROM products";
$stmt_count = $pdo->query($sql_count);
$row_count = $stmt_count->fetch(PDO::FETCH_ASSOC);
$total_produtos = $row_count['total'];

// Calcular o total de páginas
$total_paginas = ceil($total_produtos / $produtos_por_pagina);


$sql = "SELECT id, imagem, nome, descricao, preco FROM products";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$oldest_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($oldest_products as $product) {
    $id = $product['id'];
    $imagem = $product['imagem'];
    $nome = $product['nome'];
    $descricao = $product['descricao'];
    $preco = $product['preco'] ?? 0; // Se não houver preço, atribui 0


    // Gerar o link do WhatsApp
    $whatsapp_link = "https://api.whatsapp.com/send/?phone=55$whatssap&text=" . urlencode("Olá, tenho interesse neste produto. ID: $id, Nome: $nome, Preço: R$ " . number_format($preco, 2, ',', '.')) . "&app_absent=0";
}
?>



<?php include('header.php'); ?>


<div class="espacamento"></div>
 <!-- Single Page Header start -->
 <div class="container-fluid page-header py-5">
        <h1 class="text-center text-primary display-6">Nossos Arranjos</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active text-dark">Nossos Arranjos</li>
        </ol>
    </div>
    <!-- Single Page Header End -->

<div class="container py-4">
    <h1>Conheça nossos ArrAnjos</h1>
    
</div>

<section class="py-5 my-5">
    <div class="container">
        <div class="row">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-3 col-lg-3 col-xl-3 mb-4">
                        <div class="product-item2">
                            <a  href="produto.php?id=<?php echo $id; ?>" target="_blank"">
                                <div class="fruite-img">
                                    <img src="./sistema/painel/imagens/<?php echo $product['imagem']; ?>" class="img-fluid w-100 rounded-top" alt="<?php echo $product['nome']; ?>">
                                </div>

                                <div class="p-3 description2">
                                    <h4><?php echo $product['nome']; ?></h4>
                                    <p><?php echo $product['descricao']; ?></p>
                                    <div class="pricebutton">
                                        <p class="text-dark fs-5 fw-bold mb-0">
                                            R$ <?php echo number_format($product['preco'], 2, ',', '.'); ?>
                                        </p>
                                        <a style="color: #eee;" href="<?php echo $whatsapp_link ?>" target="_blank" class="btn border border-secondary rounded-pill">
                                            <i class="fa fa-shopping-bag" style="color: #eee;"></i> Comprar
                                        </a>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Não há produtos disponíveis no momento.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Paginação -->
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center">
            <?php if ($pagina_atual > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="shop.php?pagina=<?php echo $pagina_atual - 1; ?>">Anterior</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <li class="page-item <?php echo ($i == $pagina_atual) ? 'active' : ''; ?>">
                    <a class="page-link" href="shop.php?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($pagina_atual < $total_paginas): ?>
                <li class="page-item">
                    <a class="page-link" href="shop.php?pagina=<?php echo $pagina_atual + 1; ?>">Próximo</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</section>

<?php include './footer.php'; ?>
</body>

</html>