<?php

require_once './sistema/config/conexao.php';

// Número máximo de produtos a exibir
$max_products = 4;

try {
    // Consulta segura para obter os produtos
    $sql = "SELECT * FROM products LIMIT :max_products";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':max_products', $max_products, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
    exit;
}

// Verifica se existem produtos no banco de dados
if (!empty($products)) {
    // Loop para exibir os produtos
    foreach ($products as $row) {
        // Exibir cada produto
        // Código de exibição do produto...
    }
} else {
    echo '<p>Nenhum produto encontrado.</p>';
}


?>

<!-- index.php -->
<?php include('header.php'); ?>

<style>
    html,
    body {
        position: relative;
        height: 100%;
    }

    body {
        background: #eee;
        font-family: Helvetica Neue, Helvetica, Arial, sans-serif;
        font-size: 14px;
        color: #000;
        margin: 0;
        padding: 0;
    }

    .swiper {
        width: 100%;
        padding-top: 50px;
        padding-bottom: 50px;
    }

    .swiper-slide {
        background-position: center;
        background-size: cover;
        width: 300px;
        height: 100%;
    }

    .swiper-slide img {
        display: block;
        width: 100%;
    }
</style>

<main>

    <div class="  espacamento">
    </div>




    <!-- Hero Start -->
    <div class="container-fluid py-5 mb-5 hero-header">
        <div class="container py-5">
            <div class="row g-5 align-items-center text-header">

                <h1 class=" ">Arranjos Exuberance</h1>
                <h4 class="">Nossos arranjos são montados com flores artificiais de altíssima qualidade, apresentando incrível semelhança às naturais, em vasos belíssimos.</h4>
                <center>
                    <div>
                        <button><a href="shop.html">Conheça nossas opções!</a></button>
                    </div>
                </center>

            </div>
        </div>
    </div>
    <!-- Hero End -->

    <div class="container-fluid featurs ">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4">
                        <div class="featurs-icon btn-square rounded-circle bg-rosa mb-5 mx-auto">
                            <i class="fas fa-car-side fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Entrega em todo o <br> Brasil</h5>
                            <!--  <p class="mb-0">Free on order over $300</p> -->
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4">
                        <div class="featurs-icon btn-square rounded-circle bg-rosa mb-5 mx-auto">
                            <i class="fas fa-user-shield fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Pagamento <br>seguro</h5>
                            <!--  <p class="mb-0">100% security payment</p> -->
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4">
                        <div class="featurs-icon btn-square rounded-circle bg-rosa mb-5 mx-auto">
                            <i class="fas fa-exchange-alt fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>15 dias para<br> entrega</h5>
                            <!--  <p class="mb-0">30 day money guarantee</p> -->
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4">
                        <div class="featurs-icon btn-square rounded-circle bg-rosa mb-5 mx-auto">
                            <i class="fas fa-phone-alt fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Atendimento<br> 24x7</h5>
                            <!-- <p class="mb-0">Support every time fast</p> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Featurs Section End -->

    <section id="destaque">
        <div class="container">
            <div class="titulodestaque">
                <center>
                    <h1>Confira nossos destaques!</h1>
                    <h4>Stride Sports: impulsionando seu estilo e performance a cada passo</h4>
                </center>
            </div>
            <div class="row">
                <?php
                try {
                    // Consulta segura para pegar os produtos com destaque = 'SIM'
                    $sql = "SELECT id, imagem, nome, descricao, preco FROM products WHERE destaque = 'SIM' ORDER BY created_at DESC LIMIT 4";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute();
                    $featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    echo "<p>Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()) . "</p>";
                    exit;
                }

                // Verifica se existem produtos com destaque
                if (!empty($featured_products)):
                    // Loop para exibir os produtos com destaque
                    foreach ($featured_products as $row):
                        // Evitar erros ao acessar chaves
                        $id = $row['id'];
                        $imagem = $row['imagem'] ?? 'default-image.jpg';
                        $nome = $row['nome'] ?? 'Produto sem nome';
                        $descricao = $row['descricao'] ?? 'Descrição não disponível';
                        $preco = $row['preco'] ?? 0;
                        $whatsapp_link = "https://api.whatsapp.com/send/?phone=55$whatssap&text=" . urlencode("Olá, tenho interesse neste produto. ID: $id, Nome: $nome, Preço: R$ " . number_format($preco, 2, ',', '.')) . "&app_absent=0";

                ?>
                        <div class="col-md-3 col-lg-3 col-xl-3 mb-4">
                            <div class="product-item">
                                <a href="produto.php?id=<?php echo $id; ?>" target="_blank">
                                    <div class="fruite-img">
                                        <img src="./sistema/painel/imagens/<?php echo htmlspecialchars($imagem); ?>" class="img-fluid w-100 rounded-top" alt="<?php echo htmlspecialchars($nome); ?>">
                                    </div>
                                    <div class="p-3 description">
                                        <h4><?php echo htmlspecialchars($nome); ?></h4>
                                        <p><?php echo htmlspecialchars($descricao); ?></p>
                                        <div class="pricebutton">
                                            <p class="text-dark fs-6 fw-bold mb-0">
                                                R$ <?php echo number_format($preco, 2, ',', '.'); ?>
                                            </p>
                                            <a style="color: #eee;" href="<?php echo $whatsapp_link ?>" target="_blank" class="btn border border-secondary fs-6 rounded-pill">
                                                <i class="fa fa-shopping-bag" style="color: #eee;"></i> Comprar
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Não há produtos destacados no momento.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>





    <!-- Hero Start -->
    <div class="container-fluid py-5 mb-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-md-12 col-lg-7">
                    <h5 class="mb-3 text-secondary">Autenticidade e qualidade em cada passo.</h5>
                    <h2 class="mb-5  text-azul">Estilo único e conforto incomparável.</h2>

                </div>
                <div class="col-md-12 col-lg-5">
                    <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active rounded">
                                <img src="img/bannerRotativo/1.jpg" height="300px" class="img-fluid  bg-secondary rounded"
                                    alt="First slide">

                            </div>
                            <div class="carousel-item rounded">
                                <img src="img/bannerRotativo/2.jpg" height="300px" class="img-fluid  rounded"
                                    alt="Second slide">

                            </div>
                            <div class="carousel-item rounded">
                                <img src="img/bannerRotativo/3.jpg" height="300px" class="img-fluid  rounded"
                                    alt="Second slide">

                            </div>
                            <div class="carousel-item rounded">
                                <img src="img/bannerRotativo/4.jpg" height="300px" class="img-fluid  rounded" alt="Second slide">

                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselId"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselId"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->


    <section id="produtos-antigos">
        <div class="container">
            <div class="titulodestaque">
                <center>
                    <h1>Mais produtos para você!</h1>
                    <h4>Explore nossos produtos que estão disponíveis há mais tempo!</h4>
                </center>
            </div>
            <div class="row">
                <?php
                try {
                    // Consulta para pegar os produtos mais antigos que não são destaque
                    $sql = "SELECT id, imagem, nome, descricao, preco FROM products ORDER BY created_at ASC LIMIT 8";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute();
                    $oldest_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    echo "<p>Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()) . "</p>";
                    exit;
                }

                // Exibe os produtos mais antigos
                if (!empty($oldest_products)):
                    foreach ($oldest_products as $row):
                        $id = $row['id'];
                        $imagem = $row['imagem'] ?? 'default-image.jpg';
                        $nome = $row['nome'] ?? 'Produto sem nome';
                        $descricao = $row['descricao'] ?? 'Descrição não disponível';
                        $preco = $row['preco'] ?? 0;
                        $whatsapp_link = "https://api.whatsapp.com/send/?phone=55$whatssap&text=" . urlencode("Olá, tenho interesse neste produto. ID: $id, Nome: $nome, Preço: R$ " . number_format($preco, 2, ',', '.')) . "&app_absent=0";
                ?>
                        <div class="col-md-3 col-lg-3 col-xl-3 mb-4">
                            <div class="product-item">
                                <a href="produto.php?id=<?php echo $id; ?>" target="_blank">
                                    <div class="fruite-img">
                                        <img src="./sistema/painel/imagens/<?php echo htmlspecialchars($imagem); ?>" class="img-fluid w-100 rounded-top" alt="<?php echo htmlspecialchars($nome); ?>">
                                    </div>
                                    <div class="p-3 description">
                                        <h4><?php echo htmlspecialchars($nome); ?></h4>
                                        <p><?php echo htmlspecialchars($descricao); ?></p>
                                        <div class="pricebutton">
                                            <p class="text-dark fs-6 fw-bold mb-0">
                                                R$ <?php echo number_format($preco, 2, ',', '.'); ?>
                                            </p>
                                            <a style="color: #eee;" href="<?php echo $whatsapp_link ?>" target="_blank" class="btn border border-secondary fs-6 rounded-pill">
                                                <i style="color: #eee;" class="fa fa-shopping-bag"></i> Comprar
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
    </section>



    <div class="container">
        <!-- Swiper -->
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="./img/4.jpg" />
                </div>
                <div class="swiper-slide">
                    <img src="./img/10.jpeg" />
                </div>
                <div class="swiper-slide">
                    <img src="./img/11.jpg" />
                </div>
                <div class="swiper-slide">
                    <img src="./img/12.jpg" />
                </div>
                <div class="swiper-slide">
                    <img src="./img/13.jpg" />
                </div>
                <div class="swiper-slide">
                    <img src="./img/14.jpg" />
                </div>
                <div class="swiper-slide">
                    <img src="./img/15.jpg" />
                </div>
                <div class="swiper-slide">
                    <img src="./img/16.jpg" />
                </div>
                <div class="swiper-slide">
                    <img src="./img/17.jpg" />
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    <?php include('footer.php'); ?>




</main>
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".mySwiper", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
        coverflowEffect: {
            rotate: 50,
            stretch: 0,
            depth: 100,
            modifier: 1,
            slideShadows: true,
        },
        pagination: {
            el: ".swiper-pagination",
        },
    });
</script>