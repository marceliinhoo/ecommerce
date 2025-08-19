<?php
// Conexão com o banco de dados
require_once("../config/conexao.php");
$pag = 'produtos';



?>
<button onclick="inserir()" type="button" class="btn btn-primary btn-flat btn-pri"><i class="fa fa-plus" aria-hidden="true"></i> Novo Produto</button>

<div class="bs-example widget-shadow" style="padding:15px" id="listar">

</div>
<!-- Modal -->
<div class="modal fade" id="modalForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="tituloModal"></h4>
                <button id="btn-fechar" type="button" class="close bg-danger text-white" data-dismiss="modal" aria-label="Close" style="margin-top: -20px;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" id="form">
                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nome</label>
                                <input type="text" class="form-control" name="nome" id="nome" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Preço</label>
                                <input type="text" class="form-control" name="preco" id="preco" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Estoque</label>
                                <input type="text" class="form-control" name="estoque" id="estoque">
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Categoria</label>
                                <input type="text" class="form-control" name="categoria" id="categoria">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Destaque</label>
                                <select class="form-control sel2" name="destaque" id="destaque" style="width:100%;">
                                    <option value="Sim">Sim</option>
                                    <option value="Não">Não</option>


                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Obs:</label>
                                <input type="text" class="form-control" name="obs" id="obs">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group2">
                                <label>Descrição</label>
                                <textarea name="descricao" id="area" class="textareag"> </textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group2">
                                <label>Imagem Produto</label>
                                <input type="file" name="principal" onChange="carregarImgPrincipal();" id="foto-principal">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <center>
                                <div id="divImgPrincipal">
                                    <img src="images/sem-foto.png" width="100px" id="target-principal">
                                </div>
                            </center>
                        </div>
                        <input type="hidden" name="foto_atual" id="foto_atual">
                    </div>
                    <div class="row">
                        <div class="col-md-4" style="margin-top:20px">
                            <button type="submit" class="btn btn-primary">Salvar</button>
                        </div>
                    </div>
                    <input type="hidden" name="id" id="id">
                    <small>
                        <div id="mensagem" align="center" class="mt-3"></div>
                    </small>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ModalMostrar -->
<div class="modal fade" id="modalMostrar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="tituloModal"><span id="titulo_mostrar"> </span></h4>
                <button id="btn-fechar" type="button" class="close bg-danger text-white" data-dismiss="modal" aria-label="Close" style="margin-top: -10px; color:red;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row" style="border-bottom: 1px solid #cac7c7;">
                    <div class="col-md-3">
                        <span><b>Id do Imóvel: </b></span><br>
                        <span id="id_mostrar"></span>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <span><b>Nome:</b></span><br>
                            <span id="nome_mostrar"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <span><b>Preço:</b></span><br>
                            <span id="preco_mostrar"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <span><b>Estoque:</b></span><br>
                            <span id="estoque_mostrar"></span>
                        </div>
                    </div>
                </div>
                <div class="row" style="border-bottom: 1px solid #cac7c7;">
                    <div class="col-md-3">
                        <div class="form-group">
                            <span><b>Categoria:</b></span><br>
                            <span id="categoria_mostrar"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <span><b>Destaque:</b></span><br>
                            <span id="destaque_mostrar"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <span><b>Obs:</b></span><br>
                            <span id="obs_mostrar"></span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <span><b>Data Cadastro:</b></span><br>
                            <span id="data_mostrar"></span>
                        </div>
                    </div>
                </div>
                <div class="row" style="border-bottom: 1px solid #cac7c7;">
                    <div class="col-md-12">
                        <div class="form-group2">
                            <span><b>Descrição:</b></span><br>
                            <span id="area_mostrar"></span>
                        </div>
                    </div>
                </div>
                <div class="row" style="border-bottom: 1px solid #cac7c7;">
                    <div class="col-md-6">
                        <div class="form-group2">
                            <span><b>Imagem Produto:</b></span>
                            <span id="foto-principal_mostrar"></span>
                        </div>

                        <div class="col-md-6" align="center">
                            <img width="300px" id="target_principal_mostrar">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal" id="modalImagens" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Demais Imagens - <span id="nome-imagens"> </span></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -15px">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="form-fotos" method="POST" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-5">
							<div class="col-md-12 form-group">
								<label>Imagens </label>
								<input type="file" class="form-control-file" id="imgproduto" name="imgproduto[]" multiple="multiple" >

							</div>

							

						</div>

						<div class="col-md-7" id="listar-imagens">

						</div>




					</div>

					<div class="col-md-12" align="right">
						<button type="button" class="btn btn-secondary" data-dismiss="modal" id="btn-cancelar-fotos">Cancelar</button>

						<input type="hidden" class="form-control" name="id-imagens" id="id-imagens">

						<button type="submit" id="btn-fotos" name="btn-fotos" class="btn btn-primary">Salvar</button>

					</div>

					<hr>


					<small>
						<div align="center" id="mensagem_fotos" class="">

						</div>
					</small>
				</form>
			</div>

		</div>
	</div>
</div>



<script type="text/javascript">
    var pag = "<?= $pag ?>"
</script>
<script src="js/ajax.js"></script>

<script type="text/javascript">
    function carregarImgPrincipal() {
        var target = document.getElementById('target-principal');
        var file = document.querySelector("#foto-principal").files[0];

        var reader = new FileReader();

        reader.onloadend = function() {
            target.src = reader.result;
        };

        if (file) {
            reader.readAsDataURL(file);

        } else {
            target.src = "";
        }
    }
</script>




<!--AJAX PARA LISTAR OS DADOS DAS IMAGENS DOS IMÓVEIS NA MODAL -->
<script type="text/javascript">
	function listarImagens() {
		var id = $('#id-imagens').val();
		$.ajax({
			url: pag + "/listar-imagens.php",
			method: 'POST',
			data: {
				id
			},
			dataType: "text",

			success: function(result) {
				$("#listar-imagens").html(result);
			}
		});
	}
</script>





<!--AJAX PARA EXECUTAR A INSERÇÃO DAS DEMAIS FOTOS DO IMÓVEL -->
<script type="text/javascript">
	$("#form-fotos").submit(function() {

		var pag = "<?= $pag ?>";
		event.preventDefault();
		var formData = new FormData(this);

		$.ajax({
			url: pag + "/inserir-fotos.php",
			type: 'POST',
			data: formData,

			success: function(mensagem) {

				$('#mensagem_fotos').removeClass()

				if (mensagem.trim() == "Inserido com Sucesso") {
					$('#mensagem_fotos').addClass('text-success');
					//$('#nome').val('');
					//$('#cpf').val('');
					//$('#btn-cancelar-fotos').click();
					listarImagens();

				} else {

					$('#mensagem_fotos').addClass('text-danger')

				}

				$('#mensagem_fotos').text(mensagem)

			},

			cache: false,
			contentType: false,
			processData: false,
			xhr: function() { // Custom XMLHttpRequest
				var myXhr = $.ajaxSettings.xhr();
				if (myXhr.upload) { // Avalia se tem suporte a propriedade upload
					myXhr.upload.addEventListener('progress', function() {
						/* faz alguma coisa durante o progresso do upload */
					}, false);
				}
				return myXhr;
			}
		});
	});
</script>









