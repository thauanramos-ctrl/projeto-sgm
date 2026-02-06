<?php
session_start();

if (isset($_GET['sair'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM - Técnico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .centro-vazio {
            height: 65vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4 py-3 mb-4">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold"><i class="bi bi-tools me-2"></i> SGM SENAI</span>
        <a href="?sair=true" class="btn btn-danger btn-sm rounded-pill">
            <i class="bi bi-box-arrow-right"></i> Sair
        </a>
    </div>
</nav>

<div class="container">
    
    <div class="d-flex gap-3 justify-content-center mb-5">
        <a href="meus_chamados.php" class="btn btn-primary px-4">
            <i class="bi bi-list-task me-2"></i>Minhas Tarefas
        </a>
        <a href="historico.php" class="btn btn-secondary px-4">
            <i class="bi bi-archive me-2"></i>Histórico
        </a>
    </div>

    <div class="centro-vazio text-center">
        <h3 class="fw-bold text-dark">Sem tarefas pendentes</h3>
        <p class="fs-5">Você está em dia com todas as suas atividades!</p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>