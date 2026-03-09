<?php
session_start();

// Verifica se a pessoa realmente está logada. Se não estiver, chuta de volta pro login!
if (!isset($_SESSION['logado_como_colaborador'])) {
    header("Location: login.php");
    exit();
}

// Inclui a conexão para podermos listar os fornecedores
require 'conexao.php';

try {
    // Busca os fornecedores no banco de dados (ordenando pelos mais recentes)
    $sql = "SELECT id, cnpj, razao_social, email, telefone, situacao FROM fornecedores ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $fornecedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar fornecedores: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Colaborador - MSE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .navbar { background-color: #2c2c2c; }
        .foto-perfil { width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; border: 2px solid #4dd0e1; }
        .table-container { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#"><i class="fa-solid fa-bolt text-info"></i> Portal MSE</a>
            
            <div class="d-flex align-items-center text-white">
                <img src="<?php echo $_SESSION['foto_usuario']; ?>" class="foto-perfil" alt="Foto de Perfil">
                <span class="me-3 d-none d-md-inline">Olá, <strong><?php echo $_SESSION['nome_usuario']; ?></strong></span>
                
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deletado'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-check-circle"></i> Fornecedor deletado com sucesso!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-secondary"><i class="fa-solid fa-users"></i> Fornecedores Cadastrados</h3>
            <a href="index.php" class="btn btn-info text-white" style="background-color: #4dd0e1; border-color: #4dd0e1;">
                <i class="fa-solid fa-plus"></i> Novo Cadastro
            </a>
        </div>

        <div class="table-container table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>CNPJ</th>
                        <th>Razão Social</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Situação</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($fornecedores) > 0): ?>
                        <?php foreach ($fornecedores as $fornecedor): ?>
                            <tr>
                                <td>#<?php echo $fornecedor['id']; ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['cnpj']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['razao_social']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['email']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['telefone']); ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($fornecedor['situacao'] ?: 'N/A'); ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="editar.php?id=<?php echo $fornecedor['id']; ?>" class="btn btn-sm btn-primary" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    <a href="deletar.php?id=<?php echo $fornecedor['id']; ?>" class="btn btn-sm btn-danger" title="Deletar" onclick="return confirm('Tem certeza absoluta que deseja EXCLUIR o fornecedor <?php echo addslashes($fornecedor['razao_social']); ?>? Esta ação não pode ser desfeita!');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Nenhum fornecedor cadastrado ainda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>