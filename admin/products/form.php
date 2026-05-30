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
            if (isset($_GET['inserted'])) {
            ?>
                <div class="alert alert-success mb-1" role="alert">
                    Cadastro Realizado com Sucesso!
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
                    <form action="insert.php" method="post" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Descrição do Produto</label>
                            <input type="text"
                                class="form-control"
                                id="description"
                                name="description"
                                placeholder="Ex: Teclado Mecânico RGB"
                                required>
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
                                    placeholder="0,00"
                                    required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label fw-semibold">Imagem do Produto</label>
                            <input class="form-control" type="file" id="image" name="image" accept="image/*" required>
                            <div class="form-text">Faça upload de uma imagem representativa do produto.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 border-top pt-3">
                            <a href="../home.php" class="btn btn-light border">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4" style="background-color: var(--ms-blue); border: none;">
                                <i class="bi bi-check-lg me-1"></i> Salvar Produto
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>


    </div>
</div>

<?php include('../_inc/_footer.php'); ?>