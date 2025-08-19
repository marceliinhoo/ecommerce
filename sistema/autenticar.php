<?php

session_cache_limiter('private');
$cache_limiter = session_cache_limiter();

/* define o prazo do cache em 120 minutos */
session_cache_expire(120);
$cache_expire = session_cache_expire();
@session_start();


require_once 'config/conexao.php';

$usuario = $_POST['username'];
$senha = $_POST['password'];

try {
    $query = $pdo->prepare("SELECT * FROM usuarios WHERE email = :username AND senha = :password");
    $query->bindValue(":username", $usuario);
    $query->bindValue(":password", $senha); 
    $query->execute();
    $res = $query->fetchAll(PDO::FETCH_ASSOC);

    // Verifica o total de registros encontrados
    $total_reg = count($res);

    if ($total_reg > 0) {
        // Define o ID do usuário na sessão
        $_SESSION['id_usuario'] = $res[0]['id']; // Certifique-se de que a coluna 'id' existe no banco de dados
        $_SESSION['nome_usuario'] = $res[0]['nome']; // Opcional: Salvar o nome do usuário
        

        
        echo "<script>window.location='painel/index.php'</script>";
    } else {
        echo "<script>window.alert('Dados Incorretos');</script>";
        echo "<script>window.location='login.php'</script>"; // Redireciona de volta para login
    }
} catch (PDOException $e) {
    echo "Erro na consulta: " . $e->getMessage();
}
?>
