<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração de Produtos</title>
    <link rel="stylesheet" href="./css/admin.css"> <!-- Conectando o CSS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Biblioteca jQuery -->
</head>
<body>
    <div class="admin-container">
        <header>
            <h1>Adicionar Novo Produto</h1>
            <p>Preencha o formulário abaixo para adicionar um novo produto ao site.</p>
        </header>

        <form class="product-form" enctype="multipart/form-data">
            <label for="product_name">Nome do Produto:</label>
            <input type="text" id="product_name" name="product_name" required placeholder="Ex: Produto XYZ"><br><br>

            <label for="product_description">Descrição:</label>
            <textarea id="product_description" name="product_description" required placeholder="Descrição do produto..."></textarea><br><br>

            <label for="product_price">Preço:</label>
            <input type="number" id="product_price" name="product_price" step="0.01" required placeholder="Ex: 99.99"><br><br>

            <label for="product_image">Imagem do Produto:</label>
            <input type="file" id="product_image" name="product_image" accept="image/*" required><br><br>

            <input type="submit" value="Adicionar Produto" class="submit-btn">
        </form>
    </div>

    <script>
        // Função para enviar o formulário via AJAX
        $(document).ready(function() {
            $(".product-form").on("submit", function(e) {
                e.preventDefault(); // Impede o envio padrão do formulário

                var formData = new FormData(this); // Obtém os dados do formulário

                $.ajax({
                    url: 'add_product.php',  // Arquivo PHP para processar a requisição
                    type: 'POST',  // Tipo de requisição
                    data: formData,  // Dados do formulário
                    processData: false,  // Impede a transformação dos dados (necessário para FormData)
                    contentType: false,  // Impede o cabeçalho padrão de content-type
                    success: function(response) {
                        var data = JSON.parse(response); // Converte a resposta JSON

                        if (data.status === "success") {
                            alert(data.message);  // Exibe a mensagem de sucesso
                            $(".product-form")[0].reset(); // Limpa os campos do formulário
                        } else {
                            alert(data.message);  // Exibe mensagem de erro
                        }
                    },
                    error: function() {
                        alert("Ocorreu um erro ao enviar o formulário.");
                    }
                });
            });
        });
    </script>
</body>
</html>
