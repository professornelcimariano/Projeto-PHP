<?php include('_inc/_header.php'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 mb-4">
            <h2 class="fw-light">Bem-vindo, <span class="fw-bold text-primary"><?php echo explode('@', $_SESSION['user_email'])[0]; ?></span></h2>
            <p class="text-muted">Aqui está o resumo do seu sistema hoje.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-light p-3 rounded me-3">
                        <i class="bi bi-cart-plus fs-3 text-primary"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-muted">Produtos</h6>
                        <a href="products/form.php" class="text-decoration-none fw-bold">Novo Cadastro</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('_inc/_footer.php'); ?>