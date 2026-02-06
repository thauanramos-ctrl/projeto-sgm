<?php
session_start();

if (isset($_GET['sair'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$meus_chamados = [
    [
        'id' => 1, 
        'foto' => 'https://via.placeholder.com/50', 
        'local' => 'Bloco A - Sala 3',
        'descricao' => 'Ar condicionado pingando muito',
        'data' => '06/02/2026',
        'status' => 'Em Aberto'
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM - Minhas Solicitações</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .tabela-container { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .img-chamado { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6; }
        .text-descricao { max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .badge-status { font-weight: 500; padding: 0.5em 0.8em; border-radius: 50px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4 py-3 mb-4 shadow">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold"><i class="bi bi-person-badge me-2"></i> SGM SENAI</span>
        <a href="?sair=true" class="btn btn-danger btn-sm rounded-pill">
            <i class="bi bi-box-arrow-right"></i> Sair
        </a>
    </div>
</nav>

<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0 text-dark">Minhas Solicitações</h4>
        <a href="abrir_chamado.php" class="btn btn-primary px-4 shadow-sm fw-bold">
            <i class="bi bi-plus-lg me-2"></i>Nova Solicitação
        </a>
    </div>

    <div class="tabela-container">
        <?php if (empty($meus_chamados)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-list-stars display-1 opacity-25"></i>
                <p class="mt-3 fs-5">Nenhuma solicitação encontrada.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 border-0">ID</th>
                            <th class="border-0">Foto</th>
                            <th class="border-0">Local</th>
                            <th class="border-0">Descrição</th>
                            <th class="border-0">Data</th>
                            <th class="border-0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($meus_chamados as $chamado): ?>
                        <tr>
                            <td class="ps-3 fw-bold">#<?php echo $chamado['id']; ?></td>
                            <td>
                                <img src="<?php echo $chamado['foto']; ?>" alt="Evidência" class="img-chamado">
                            </td>
                            <td><i class="bi bi-geo-alt me-1 text-danger"></i><?php echo $chamado['local']; ?></td>
                            <td>
                                <div class="text-descricao text-muted" title="<?php echo $chamado['descricao']; ?>">
                                    <?php echo $chamado['descricao']; ?>
                                </div>
                            </td>
                            <td><?php echo $chamado['data']; ?></td>
                            <td>
                                <span class="badge badge-status bg-warning text-dark">
                                    <i class="bi bi-clock me-1"></i><?php echo $chamado['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>