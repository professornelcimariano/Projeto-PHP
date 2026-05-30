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
                    <form action="insert.php" method="post">

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nome do Carro</label>
                            <input type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                placeholder="Ex: Carro Sedan - Modelo XYZ"
                                required>
                            <div class="form-text">Insira o nome do carro</div>
                        </div>

                        <div class="mb-4">
                            <label for="placa" class="form-label fw-semibold">Placa</label>
                            <input type="text"
                                class="form-control"
                                id="placa"
                                name="placa"
                                placeholder="Ex: ABC-1234"
                                required>
                            <div class="form-text">Insira a placa do carro</div>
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