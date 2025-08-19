<?php
// Inicia a sessão
session_start();
require_once 'config/conexao.php';

//CRIAR UM USUÁRIO ADMINISTRADOR CASO NÃO EXISTA NENHUM
$query = $pdo->query("SELECT * FROM usuarios");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_reg = @count($res);
if ($total_reg == 0) {
    $pdo->query("INSERT INTO usuarios SET nome = 'Administrador', email='contato@stridssports.com.br', senha='123456', foto = 'sem-perfil.jpg''");
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/8.1.0/mdb.min.css" rel="stylesheet" />
</head>



<body>

    <section class="vh-100" style="background: linear-gradient(to right, #26C3B9, #0573BF);">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col col-xl-10">
                    <div class="card" style="border-radius: 1rem;">
                        <div class="row g-0">
                            <div class="col-md-6 col-lg-5 d-flex justify-content-center align-items-center">
                                <img src="../img/logo2.png"
                                    alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">

                                    <form action="autenticar.php" method="POST">



                                        <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Entre em sua conta</h5>

                                        <!-- Campo de Email -->
                                        <div data-mdb-input-init class="form-outline mb-4">
                                            <input type="email" id="emai" name="username" class="form-control form-control-lg" required />
                                            <label class="form-label" for="username">Email</label>
                                        </div>

                                        <!-- Campo de Senha -->
                                        <div data-mdb-input-init class="form-outline mb-4">
                                            <input type="password" id="password" name="password" class="form-control form-control-lg" required />
                                            <label class="form-label" for="password">Senha</label>
                                        </div>

                                        <!-- Botão de Login -->
                                        <div class="pt-1 mb-4">
                                            <button class="btn btn-dark btn-lg btn-block" type="submit">Login</button>
                                        </div>



                                        <a class="small text-muted" href="#" data-bs-toggle="modal" data-bs-target="#modalRecuperar">Esqueceu a senha?</a>

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Modal -->
    <div class="modal fade" id="modalRecuperar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Recuperar Senha</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="form-recuperar" method="POST">
                    <div class="modal-body">
                        <input type="email" id="email" name="email" class="form-control form-control-sm" required placeholder="Digite seu email de Cadastro" />
                    </div>
                    <div class="modal-footer">

                        <button type="submit" class="btn btn-secondary">Recuperar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


    <script type="text/javascript">
        $("#form-recuperar").submit(function() {

            event.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: "recuperar.php",
                type: 'POST',
                data: formData,

                success: function(mensagem) {

                    $('#mensagem').removeClass()
                    $('#mensagem').addClass('text-info')
                    $('#mensagem').text("Enviando!!")

                    if (mensagem.trim() === 'Senha Enviada para o Email!') {

                        $('#mensagem').addClass('text-success')

                        $('#email').val('');

                        $('#mensagem').text(mensagem)
                        //$('#btn-fechar').click();
                        //location.reload();


                    } else {

                        $('#mensagem').addClass('text-danger')
                        $('#mensagem').text(mensagem)

                    }


                },

                cache: false,
                contentType: false,
                processData: false,

            });

        });
    </script>


    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/8.1.0/mdb.umd.min.js"></script>
</body>

</html>