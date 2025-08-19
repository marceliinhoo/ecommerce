<?php 
require_once './sistema/config/conexao.php';
include('header.php');
 ?>

<body>

<div class="  espacamento">
    </div>


    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Contato</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active text-white">Contato</li>
        </ol>
    </div>
    <!-- Single Page Header End -->


    <!-- Contact Start -->
    <div class="container-fluid contact py-5">
        <div class="container py-5">
            <div class="p-5 bg-light rounded">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="text-center mx-auto" style="max-width: 700px;">
                            <h1 class="text-primary">Entre em contato conosco</h1>
                            <p class="mb-4">Tem alguma dúvida sobre nossos produtos ou gostaria de mais informações? Estamos aqui para ajudar! Entre em contato conosco para saber mais sobre nossa variedade de sabonetes naturais. Teremos o maior prazer em atendê-lo e proporcionar uma experiência única de cuidados com a pele. Aguardamos seu contato!</p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="h-100 rounded">
                            
                            <iframe class="rounded w-100" style="height: 400px;"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3659.855728017313!2d-46.591662199999995!3d-23.465667999999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94cef5d797027cc7%3A0xb481ad5f2c79ec84!2sR.%20Calandra%2C%20346%20-%20Vila%20Germinal%2C%20S%C3%A3o%20Paulo%20-%20SP%2C%2002275-000!5e0!3m2!1spt-BR!2sbr!4v1705351134526!5m2!1spt-BR!2sbr"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <form action="" method="POST">
                            <input type="text" class="w-100 form-control border-0 py-3 mb-4" placeholder="Seu Nome">
                            <input type="email" class="w-100 form-control border-0 py-3 mb-4" placeholder="Seu Email">
                            <textarea class="w-100 form-control border-0 mb-4" rows="5" cols="10" placeholder="Sua Mensagem"></textarea>
                            <input type="hidden" name="_next" target="_blank" value="" />
                             <button class="w-100 btn form-control border-secondary py-3 bg-white text-primary "type="submit">Enviar</button>
                        </form>
                    </div>
                    <div class="col-lg-5">
                        <div class="d-flex p-4 rounded mb-4 bg-white">
                            <i class="fas fa-map-marker-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Endereço</h4>
                                <p class="mb-2"><?php echo $endereco?></p>
                            </div>
                        </div>
                        <div class="d-flex p-4 rounded mb-4 bg-white">
                            <i class="fas fa-envelope fa-2x text-primary me-4"></i>
                            <div>
                                <h4>E-mail</h4>
                                <p class="mb-2"><?php echo $email?></p>
                            </div>
                        </div>
                        <div class="d-flex p-4 rounded bg-white">
                            <i class="fas fa-phone-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Telefone</h4>
                                <p class="mb-2"><?php echo $telefone?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


 
<!-- Copyright End -->
<?php include('footer.php'); ?>
