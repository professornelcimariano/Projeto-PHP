<?php
include('../_inc/_header.php');
include('../../_conn/connect.php');
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../home.php" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Produtos</li>
                </ol>
            </nav>
            <h2 class="fw-light">Cadastrar <span class="fw-bold text-primary">Novo Produto</span></h2>

            <?php
            if (isset($_GET['updated'])) {
            ?>
                <div class="alert alert-success mb-1" role="alert">
                    Edição Realizada com Sucesso!
                </div>
            <?php
            }
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-2"></i> Informações do Produto
                </div>
                <div class="card-body p-4">
                    <?php
                    if (isset($_GET['id'])) {
                        $id = $_GET['id'];

                        $sql = "SELECT * FROM products WHERE id = :id";
                        $stmt = $pdo->prepare($sql);
                        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                        $stmt->execute();
                        $product = $stmt->fetch(PDO::FETCH_ASSOC);

                        if (!$product) {
                            echo '<div class="alert alert-danger" role="alert">Produto não encontrado.</div>';
                            exit();
                        }

                    ?>
                        <form action="update.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Descrição do Produto</label>
                                <input type="text"
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    value="<?php echo $product['description']; ?>">
                                <div class="form-text">Insira o nome comercial do item.</div>
                            </div>

                            <div class="mb-4">
                                <label for="price" class="form-label fw-semibold">Preço (R$)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">R$</span>
                                    <input type="number"
                                        step="0.01"
                                        class="form-control"
                                        id="price"
                                        name="price"
                                        value="<?php echo $product['price']; ?>">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                                <a href="../home.php" class="btn btn-light border">Cancelar</a>
                                <button type="submit" class="btn btn-primary px-4" style="background-color: var(--ms-blue); border: none;">
                                    <i class="bi bi-check-lg me-1"></i> Editar Produto
                                </button>
                            </div>

                        </form>

                    <?php
                    } else {
                        echo '<div class="alert alert-danger" role="alert">ID do produto não fornecido.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>


    </div>
</div>

<?php include('../_inc/_footer.php'); ?>