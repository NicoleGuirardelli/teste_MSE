<?php
session_start();
require 'conexao.php';

if (!isset($_GET['id'])) {
    die("ID do fornecedor não fornecido.");
}

$id = $_GET['id'];

try {
    // Busca os dados do fornecedor específico
    $sql = "SELECT * FROM fornecedores WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    $fornecedor = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$fornecedor) {
        die("Fornecedor não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Fornecedor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #e9ecef; padding: 40px;">

<div class="container">
    <div class="form-container mx-auto bg-white p-4 rounded shadow" style="max-width: 900px;">
        <h2 class="text-center mb-4 text-warning">Editar Fornecedor</h2>

        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $fornecedor['id']; ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">CNPJ</label>
                    <input type="text" name="cnpj" class="form-control" value="<?php echo htmlspecialchars($fornecedor['cnpj']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Razão Social</label>
                    <input type="text" name="razao_social" class="form-control" value="<?php echo htmlspecialchars($fornecedor['razao_social']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nome Fantasia</label>
                    <input type="text" name="nome_fantasia" class="form-control" value="<?php echo htmlspecialchars($fornecedor['nome_fantasia']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($fornecedor['email']); ?>" required>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12 text-center">
                    <a href="painel.php" class="btn btn-secondary px-4 me-2">Cancelar</a>
                    <button type="submit" class="btn btn-success px-5">Salvar Alterações</button>
                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>