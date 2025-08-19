<?php require_once('sistema/config/conexao.php')?>
<!-- Footer Start -->
<div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
    <div class="container ">
        <div class="pb-4 mb-4" style="border-bottom: 1px solid rgba(226, 175, 24, 0.5) ;">
            <div class="row g-4">
                <div class="col-lg-4 h1">
                    <a href="#">
                        <h1 class="text-white " style="text-align:justify"><?php echo $nome_sistema?></h1>

                    </a>
                </div>
                <!-- <div class="col-lg-6">
                            <div class="position-relative mx-auto">
                                <input class="form-control border-0 w-100 py-3 px-4 rounded-pill" type="number" placeholder="Your Email">
                                <button type="submit" class="btn btn-primary border-0 border-secondary py-3 px-4 position-absolute rounded-pill text-white" style="top: 0; right: 0;">Subscribe Now</button>
                            </div>
                        </div> -->
                <div class="col-lg-8">
                    <div class="d-flex justify-content-end pt-3">
                        <a class="btn  btn-outline-primary me-2 btn-md-square rounded-circle" target="_blank"
                            href="<?php echo $instagram?>"><i class="fab fa-instagram fab-2xl"></i></a>
                        <a class="btn btn-outline-primary me-2 btn-md-square rounded-circle" target="_blank" href="<?php echo $facebook?>"><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-primary me-2 btn-md-square rounded-circle" target="_blank" href="<?php echo $youtube?>"><i
                                class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-primary btn-md-square rounded-circle" target="_blank" href="<?php echo $linkedin?>"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <footer>

            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Porque comprar!</h4>
                        <p class="mb-4 text-light" style="text-align: justify;">Nossos arranjos são montados com flores artificiais de altíssima qualidade, apresentando incrível semelhança às naturais, em vasos belíssimos.Feito para durar e encantar. </p>

                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex flex-column text-light footer-item">
                        <h4 class="text-light mb-3">Informações</h4>
                        <a class="btn-link text-light" href="">Sobre Nós</a>
                        <a class="btn-link text-light" href="politica.php">Politica de Privacidade</a>
                        <a class="btn-link text-light" href="termos.php">Termo de uso</a>

                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Contato</h4>
                        <p class="text-start text-light"><strong>Endereço:</strong><?php echo $endereco?></p>
                        <p class="text-start text-light"><strong>Email:</strong> <?php echo $email?></p>
                        <p class="text-start text-light"><strong>Telefone:</strong> <?php echo $telefone?></p>
                        <p class="text-start text-light"><strong>Tipos de pagamento</strong></p>
                        <img src="img/payment.png" class="img-fluid" width="200px" alt="">
                    </div>
                </div>

            </div>

        </footer>

    </div>
</div>
<!-- Footer End -->

<!-- Copyright Start -->
<footer>
    <div class="container-fluid  bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a
                            href="#"></i><?php echo $nome_sistema?></a>,
                        todos direitos reservados.</span>
                </div>
                <div class="col-md-6 my-auto text-center text-md-end text-white">
                    Designed By <a class="border-bottom" href="https://iohost.com.br">IOHOST</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- whatsapp -->

<a href="https://api.whatsapp.com/send/?phone=<?php echo $whatssap?>&text&app_absent=0" class="float" target="_blank">
    <i class="fa fa-whatsapp my-float"></i>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <style>
        .float {
            right: 25px;
            position: fixed;
            width: 50px;
            height: 50px;
            bottom: 80px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
        }

        .my-float {
            margin-top: 12px;
        }


        @media (max-width: 590px) {
            .float {
                display: none;
            }

            .my-float {
                margin-top: 16px;
            }

        }
    </style>
</a>

<a href="<?php echo $instagram?>" class="float2" target="_blank">
    <i class="fa fa-instagram my-float2"></i>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <style>
        .float2 {
            right: 25px;
            position: fixed;
            width: 50px;
            height: 50px;
            bottom: 135px;
            background-image: linear-gradient(to right, #833ab4, #d325c4);
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
        }

        .my-float2 {
            margin-top: 12px;
        }


        @media (max-width: 590px) {
            .float2 {
                display: none;
            }

            .my-float2 {
                margin-top: 16px;
            }

        }
    </style>
</a>

<!-- Copyright End -->
</body>

</html>