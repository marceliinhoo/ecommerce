<?php require_once('sistema/config/conexao.php')?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nome_sistema?></title>
    <!-- Link para o Font Awesome (caso precise dos ícones) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <!-- CSS do Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Favicon geral -->
    <link rel="icon" href="sistema/images/favicon.ico" type="image/x-icon">

    <!-- Favicon para iOS -->
    <link rel="apple-touch-icon" href="img/apple-touch-icon.png">

    <!-- Favicon para Android -->
    <link rel="icon" sizes="192x192" href="img/android-icon-192x192.png">

    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/shop.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="stylesheet" href="./css/home.css">

</head>

<body>

    <!-- Header -->
    <div class="container-fluid fixed-top">

        <div class="container topbar bg-azul d-none d-lg-block ">
            <div class="d-flex justify-content-between">
                <div class="top-info ps-2">
                    <small class="me-3">
                        <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                        <a href="#" class="text-white"><?php echo $endereco?></a>
                    </small>
                    <small class="me-3">
                        <i class="fas fa-envelope me-2 text-warning"></i>
                        <a href="#" class="text-white"><?php echo $email?></a>
                    </small>
                </div>
                <div class="top-link pe-2">
                    <a href="#" class="text-white">
                        <small class="text-white mx-2">Política de privacidade</small> /
                    </a>
                    <a href="#" class="text-white">
                        <small class="text-white mx-2">Termo de uso</small>
                    </a>
                </div>
            </div>
        </div>


        <div class="container px-0">
            <nav class="navbar navbar-light bg-white navbar-expand-xl  ">
                <a href="index.php">
                    <img src="./sistema/images/<?php echo $logo?>" class="img-fluid " width="100px" alt="">
                </a>
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                    <div class="navbar-nav mx-auto">
                        <a href="index.php" class="nav-item nav-link" style="font-size: 18px">Home</a>
                        <a href="shop.php" class="nav-item nav-link" style="font-size: 18px;">Nossos Arranjos</a>
                        <a href="contato.php" class="nav-item nav-link" style="font-size: 18px;">Contato</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <!-- JS do Bootstrap (com dependências) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script><!--  -->


    <!-- JS Personalizado -->
    <script>
        $(window).scroll(function() {
            if ($(window).width() < 992) {
                if ($(this).scrollTop() > 55) {
                    $('.fixed-top').addClass('shadow');
                } else {
                    $('.fixed-top').removeClass('shadow');
                }
            } else {
                if ($(this).scrollTop() > 55) {
                    $('.fixed-top').addClass('shadow').css('top', -55);
                } else {
                    $('.fixed-top').removeClass('shadow').css('top', 0);
                }
            }
        });
    </script>
</body>

</html>