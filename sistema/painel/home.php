<?php
require_once("../config/conexao.php"); // Conexão com o banco de dados

try {
	// Consulta para contar o total de produtos cadastrados
	$query = "SELECT COUNT(*) AS total_produtos FROM products";
	$stmt = $pdo->prepare($query);
	$stmt->execute();
	$result = $stmt->fetch(PDO::FETCH_ASSOC);

	// Total de produtos
	$totalProdutos = $result['total_produtos'] ?? 0;
} catch (PDOException $e) {
	echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
	exit;
}

try {
	// Consulta para somar o total de estoque de todos os produtos
	$query = "SELECT SUM(estoque) AS total_estoque FROM products";
	$stmt = $pdo->prepare($query);
	$stmt->execute();
	$result = $stmt->fetch(PDO::FETCH_ASSOC);

	// Total de estoque
	$totalEstoque = $result['total_estoque'] ?? 0;
} catch (PDOException $e) {
	echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
	exit;
}
?>
<style>
	.card {
		display: flex;
		align-items: center;
		justify-content: center;
		text-align: center;
		height: 150px;
		border: 1px solid #ddd;
		border-radius: 8px;
		box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
	}

	.card h5 {
		font-size: 2rem;
		color: #333;
	}

	.card p {
		margin: 0;
		font-size: 1rem;
		color: #777;
	}
</style>

<div class="container mt-5">
	<div class="row">
		<div class="col-md-5 offset-md-3">
			<div class="card">
				<div>
					<h5><?php echo $totalProdutos; ?></h5>
					<p>Total de Produtos Cadastrados</p>
				</div>
			</div>
		</div>
		<div class="col-md-5 offset-md-3">
			<div class="card">
				<div>
					<h5><?php echo $totalEstoque; ?></h5>
					<p>Total de Estoque</p>
				</div>
			</div>
		</div>
	</div>
</div>

