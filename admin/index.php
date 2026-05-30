<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin </title>
    <link rel="stylesheet" href="../public/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
<?php
    // echo md5('admin123')
?>
    <div class="min-vh-100 d-flex align-items-center justify-content-center ">
        <div class="w-100 bg-dark-subtle p-5" style="max-width: 440px; padding: 2rem;">
            <!-- Icone de cadeado -->
            <h1 class="h4 fw-semibold mb-1"> <i class="bi bi-lock"></i> Painel Adm</h1>
            <hr>
            <form action="logar.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">E-mail</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-person text-secondary"></i>
                        </span>
                        <input type="email" id="email" name="email" class="form-control border-start-0 ps-0" placeholder="exemplo@email.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="pass" class="form-label small fw-semibold">Senha</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-key text-secondary"></i>
                        </span>
                        <input type="password" id="pass" name="pass" class="form-control border-start-0 ps-0" placeholder="Digite sua senha" required>
                    </div>
                </div>

                <p class="text-muted" style="font-size: 0.75rem;">
                    Ao continuar, você concorda com os <a href="#" class="text-decoration-none">Termos de serviço</a> e a <a href="#" class="text-decoration-none">Política de privacidade</a> da Microsoft.
                </p>

                <button type="submit" class="btn btn-primary w-100 mt-2 py-2 fw-semibold">
                    Avançar
                </button>

            </form>

        </div>
    </div>



</body>
<script src="../public/bootstrap/js/bootstrap.min.js"></script>

</html>