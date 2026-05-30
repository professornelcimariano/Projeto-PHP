<?php 
require_once '../../_conn/connect.php';
include('../_inc/_header.php'); 

// Busca os dados no banco
$sql = "SELECT * FROM products ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-light">Gerenciar <span class="fw-bold text-primary">Produtos</span></h2>
            <p class="text-muted small">Visualize, edite ou remova itens do seu catálogo.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="form.php" class="btn btn-primary shadow-sm" style="background-color: var(--ms-blue); border: none;">
                <i class="bi bi-plus-lg me-1"></i> Adicionar Novo
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Lista de Itens Cadastrados</span>
            <span class="badge bg-light text-dark border"><?php echo count($products); ?> itens</span>
        </div>
        <div class="card-body p-0"> <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 80px;">ID</th>
                            <th> Imagem </th>
                            <th>Descrição</th>
                            <th>Preço</th>
                            <th class="text-center" style="width: 150px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($products) > 0): ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td class="ps-4 text-muted">#<?php echo $product['id']; ?></td>
                                    <td>
                                        <?php if (!empty($product['image'])): ?>
                                            <img src="../../uploads/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['description']); ?>" class="img-thumbnail" style="max-width: 100px;">
                                        <?php else: ?>
                                            <span class="text-muted">Nenhuma imagem</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($product['description']); ?></td>
                                    <td>R$ <?php echo number_format($product['price'], 2, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="edit.php?id=<?php echo $product['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="delete.php?id=<?php echo $product['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               title="Excluir"
                                               onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Nenhum produto encontrado.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../_inc/_footer.php'); ?>