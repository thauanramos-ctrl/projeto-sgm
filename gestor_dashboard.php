<?php
session_start();

if (isset($_GET['sair'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$novas = 0;
$atendimento = 0;
$criticos = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM - Painel de Controle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-indicador { border: none; border-radius: 12px; transition: all 0.3s ease; }
        .card-indicador:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 py-3 mb-4 shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#"><i class="bi bi-gear-wide-connected"></i> SGM SENAI</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-light me-3 d-none d-md-block">Bem-vindo, <strong>Gestor</strong></span>
            <a href="?sair=true" class="btn btn-danger btn-sm rounded-pill">
                <i class="bi bi-box-arrow-right"></i> Sair
            </a>
        </div>
    </div>
</nav>

<div class="container">
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-white p-3 rounded shadow-sm d-flex gap-3 flex-wrap">
                <a href="gestor_chamados.php" class="btn btn-primary px-4">
                    <i class="bi bi-list-check me-2"></i>Gerenciar Todos os Chamados
                </a>
                <a href="configuracoes.php" class="btn btn-secondary px-4">
                    <i class="bi bi-sliders me-2"></i>Configurar Ambiente
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-indicador bg-white border-start border-primary border-5 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small fw-bold">Novas Solicitações</h6>
                            <h2 class="display-6 fw-bold m-0"><?php echo $novas; ?></h2>
                        </div>
                        <i class="bi bi-envelope-paper fs-1 text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-indicador bg-white border-start border-warning border-5 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small fw-bold">Em Atendimento</h6>
                            <h2 class="display-6 fw-bold m-0"><?php echo $atendimento; ?></h2>
                        </div>
                        <i class="bi bi-person-gear fs-1 text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-indicador bg-white border-start border-danger border-5 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase small fw-bold">Críticos / Urgente</h6>
                            <h2 class="display-6 fw-bold m-0 text-danger"><?php echo $criticos; ?></h2>
                        </div>
                        <i class="bi bi-lightning-charge fs-1 text-danger opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>