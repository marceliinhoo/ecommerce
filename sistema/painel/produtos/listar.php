<?php
require_once("../../config/conexao.php");

echo <<<HTML
<small>
HTML;

$query = $pdo->query("SELECT * FROM products ORDER BY id DESC"); // Certifique-se de que os nomes das colunas no banco estão corretos
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_reg = @count($res);

if ($total_reg > 0) {
	echo <<<HTML
    <table class="table table-hover" id="tabela">
        <thead> 
            <tr> 
                <th>ID</th> 
                <th>Imagem</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Destaque</th> 
                <th>Data de Cadastro</th>
                <th>Ações</th>
            </tr> 
        </thead> 
        <tbody> 

			
HTML;

	for ($i = 0; $i < $total_reg; $i++) {
		// Mapear os campos do banco de dados
		$id =  $res[$i]['id'];
		$nome = $res[$i]['nome'];
		$foto = $res[$i]['imagem']; // Imagem padrão
		$descricao = $res[$i]['descricao'];
		$preco = $res[$i]['preco']; // Formatação de preço
		$estoque = $res[$i]['estoque'];
		$destaque = $res[$i]['destaque'];
		$categoria = $res[$i]['categoria'];
		$obs = $res[$i]['obs'];
		$data = date('d/m/Y', strtotime($res[$i]['created_at'])); // Formatar a data

		


		echo <<<HTML
        <tr> 
            <td>{$id}</td> 
            <td><img src="/Arranjos/sistema/painel/imagens/{$foto}" width="50"></td>
            <td>{$nome}</td> 
            <td>R$ {$preco}</td> 
            <td>{$estoque}</td>
            <td>{$destaque}</td> 
            <td>{$data}</td> 
            
            <td>
                <big><a href="#" onclick="editar('{$id}', '{$nome}', '{$preco}', '{$estoque}', '{$categoria}', '{$destaque}', '{$obs}', '{$descricao}', '{$foto}')" title="Editar Dados"><i class="fa fa-edit text-primary"></i></a></big>

				<big><a href="#" onclick="mostrar('{$id}','{$nome}','{$preco}','{$estoque}','{$categoria}', '{$destaque}', '{$obs}', '{$descricao}', '{$foto}', '{$data}')" title="Ver Dados"><i class="fa fa-info-circle text-secondary"></i></a></big>
                
				<a href="#" onclick="imagens('{$id}', '{$nome}')" class='text-dark mr-1' title='Inserir Imagens' style="margin-right:2px"><i class='fa fa-file-image-o'></i></a>	

                <li class="dropdown head-dpdn2" style="display: inline-block;">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><big><i class="fa fa-trash-o text-danger"></i></big></a>
                    <ul class="dropdown-menu" style="margin-left:-230px;">
                        <li>
                            <div class="notification_desc2">
                                <p>Confirmar Exclusão? <a href="#" onclick="excluir('{$id}', '{$nome}')"><span class="text-danger">Sim</span></a></p>
                            </div>
                        </li>                                        
                    </ul>
                </li>
            </td>  
        </tr> 
HTML;
	}

	echo <<<HTML
        </tbody> 
        <small><div align="center" id="mensagem-excluir"></div></small>
    </table>
</small>
HTML;
} else {
	echo 'Não possui nenhum registro cadastrado!';
}

?>



<script type="text/javascript">
	// Inicializar DataTables
	$(document).ready(function() {
		$('#tabela').DataTable({
			"ordering": false,
			"stateSave": true,
		});
		$('#tabela_filter label input').focus();
	});



	// Função para limpar os campos do formulário
	function limparCampos() {
		$('#id').val('');
		$('#nome').val('');
		$('#preco').val('');
		$('#estoque').val('');
		$('#categoria').val('');
		$('#obs').val('');
		$('#area').val('');
		$('#modalForm').modal('show');
		$('#descricao').text('');
		$('#foto-principal').val('');
		$('#target-principal').attr('src', './imagens/' + foto);
	}
</script>

<script>
	// Função para abrir o modal de edição
	function editar(id, nome, preco, estoque, categoria, destaque, obs, descricao, foto) {

		// Corrige a formatação da descrição, substituindo "+" por quebras de linha
		while (descricao.includes(' +  + ')) {
			descricao = descricao.replace(' +  + ', '\n');
		}

		// Preenche os campos do modal
		$('#id').val(id);
		$('#nome').val(nome);
		$('#preco').val(preco);
		$('#estoque').val(estoque);
		$('#categoria').val(categoria);
		$('#destaque').val(destaque);
		$('#obs').val(obs);
		$('#area').val(descricao);
		$('#tituloModal').text('Editar Registro');
		$('#modalForm').modal('show');
		$('#foto-principal').val('');
		$('#foto_atual').val(foto);
		$('#target-principal').attr('src', './imagens/' + foto);
	}


	function mostrar(id, nome, preco, estoque, categoria, destaque, obs, descricao, foto, data) {

		for (let letra of descricao) {
			if (letra === '+') {
				descricao = descricao.replace(' +  + ', '\n')
			}
		}
		$('#id_mostrar').text(id);
		$('#nome_mostrar').text(nome);
		$('#preco_mostrar').text(preco);
		$('#estoque_mostrar').text(estoque);
		$('#categoria_mostrar').text(categoria);
		$('#destaque_mostrar').text(destaque);
		$('#obs_mostrar').text(obs);
		$('#area_mostrar').html(descricao);
		$('#data_mostrar').text(data);
		$('#target_principal_mostrar').attr('src', './imagens/' + foto);


		$('#modalMostrar').modal('show');
	}

	function imagens(id, nome){
    $('#id-imagens').val(id);    
    $('#nome-imagens').text(nome);
    $('#modalImagens').modal('show');
    $('#mensagem_fotos').text(''); 
    $('#target-produto').attr('src','imagens/detalhes-produtos/sem-foto.png');
	$('#imgproduto').val('');
    listarImagens();   
}
</script>