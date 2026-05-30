<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$url_base = "http://localhost/projeto-sistema-final/";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin System | Microsoft Style</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --ms-blue: #0078d4;
            --ms-dark-blue: #005a9e;
            --ms-black: #201f1e;
            --ms-gray-bg: #f3f2f1;
            --ms-white: #ffffff;
            --sidebar-width: 260px;
        }

        body { 
            font-family: 'Segoe UI', 'Open Sans', system-ui, -apple-system, sans-serif; 
            background-color: var(--ms-gray-bg); 
            color: var(--ms-black);
            overflow-x: hidden;
        }

        /* Navbar Superior (Estilo Office 365) */
        .navbar-ms {
            background-color: var(--ms-blue);
            color: white;
            padding: 0.5rem 1rem;
            z-index: 1040;
            position: fixed;
            width: 100%;
            top: 0;
        }

        /* Sidebar */
        .main-sidebar { 
            height: 100vh; 
            width: var(--sidebar-width); 
            position: fixed; 
            left: 0; 
            top: 0; 
            background-color: var(--ms-white); 
            border-right: 1px solid #edebe9;
            padding-top: 60px; 
            z-index: 1030;
            transition: all 0.3s;
        }

        .nav-link { 
            color: var(--ms-black); 
            padding: 12px 20px; 
            display: flex; 
            align-items: center; 
            font-size: 14px;
            border-left: 4px solid transparent;
        }

        .nav-link:hover { 
            background-color: #f3f2f1; 
            color: var(--ms-blue); 
        }

        .nav-link.active {
            background-color: #eff6fc;
            color: var(--ms-blue);
            border-left-color: var(--ms-blue);
            font-weight: 600;
        }

        /* Submenu */
        .nav-treeview { list-style: none; padding: 0; background-color: #faf9f8; }
        .nav-treeview .nav-link { padding-left: 50px; }

        /* Conteúdo Principal */
        .content-wrapper { 
            margin-left: var(--sidebar-width); 
            padding: 80px 30px 30px 30px; 
            transition: all 0.3s;
        }

        .card { border-radius: 2px; border: none; box-shadow: 0 1.6px 3.6px 0 rgba(0,0,0,0.132), 0 0.3px 0.9px 0 rgba(0,0,0,0.108); }
        .card-header { background-color: transparent; border-bottom: 1px solid #f3f2f1; font-weight: 600; }

        /* Responsividade */
        @media (max-width: 992px) {
            .main-sidebar { left: calc(var(--sidebar-width) * -1); }
            .content-wrapper { margin-left: 0; }
            .main-sidebar.active { left: 0; }
            .sidebar-overlay { 
                display: none; 
                position: fixed; 
                width: 100vw; 
                height: 100vh; 
                background: rgba(0,0,0,0.3); 
                z-index: 1025; 
            }
            .sidebar-overlay.active { display: block; }
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="overlay"></div>

    <nav class="navbar navbar-ms">
        <div class="container-fluid">
            <button class="btn btn-link text-white d-lg-none" id="sidebarCollapse">
                <i class="bi bi-list fs-3"></i>
            </button>
            <span class="navbar-brand mb-0 h1 text-white ms-2">Microsoft <strong>Admin</strong></span>
            <div class="ms-auto d-flex align-items-center">
                <small class="me-3 d-none d-sm-block"><?php echo $_SESSION['user_email']; ?></small>
                <i class="bi bi-person-circle fs-4"></i>
            </div>
        </div>
    </nav>

    <aside class="main-sidebar" id="sidebar">
        <nav class="mt-2">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="<?= $url_base ?>admin/home.php" class="nav-link">
                        <i class="bi bi-house-door me-3"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#menu-produtos">
                        <i class="bi bi-box-seam me-3"></i> 
                        <span>Produtos</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse" id="menu-produtos">
                        <ul class="nav flex-column nav-treeview">
                            <li><a href="<?= $url_base ?>admin/products/form.php" class="nav-link">Cadastrar</a></li>
                            <li><a href="<?= $url_base ?>admin/products/select.php" class="nav-link">Listar </a></li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#menu-estudantes">
                        <i class="bi bi-box-seam me-3"></i> 
                        <span>Estudantes</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse" id="menu-estudantes">
                        <ul class="nav flex-column nav-treeview">
                            <li><a href="<?= $url_base ?>admin/students/form.php" class="nav-link">Cadastro</a></li>
                            <li><a href="<?= $url_base ?>admin/students/select.php" class="nav-link">Listar</a></li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#menu-carros">
                        <i class="bi bi-box-seam me-3"></i> 
                        <span>Carros</span>
                        <i class="bi bi-chevron-down ms-auto small"></i>
                    </a>
                    <div class="collapse" id="menu-carros">
                        <ul class="nav flex-column nav-treeview">
                            <li><a href="<?= $url_base ?>admin/cars/form.php" class="nav-link">Cadastro</a></li>
                            <li><a href="<?= $url_base ?>admin/cars/select.php" class="nav-link">Listar</a></li>
                        </ul>
                    </div>
                </li>


                <li class="nav-item mt-auto">
                    <a href="logout.php" class="nav-link text-danger">
                        <i class="bi bi-box-arrow-right me-3"></i> Sair
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <main class="content-wrapper">