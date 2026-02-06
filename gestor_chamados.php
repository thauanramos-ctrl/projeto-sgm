<?php
session_start();

// Simulação de dados (No futuro, virão do seu banco de dados)
$chamados = [
    ["id" => 101, "solicitante" => "João Silva", "local" => "Laboratório 03", "prioridade" => "Alta", "tecnico" => "Carlos Eduardo", "status" => "Em Atendimento"],
    ["id" => 102, "solicitante" => "Maria Souza", "local" => "Secretaria", "prioridade" => "Baixa", "tecnico" => "Ana Paula", "status" => "Concluído"],
    ["id" => 103, "solicitante" => "Ricardo Lima", "local" => "Auditório", "prioridade" => "Crítica", "tecnico" => "Pendente", "status" => "Aberto"]
];

function getBadgeColor($valor) {
    switch (strtolower($valor)) {
        case 'alta': case 'crítica': case 'aberto': return 'danger';
        case 'em atendimento': return 'warning text-dark';
        case 'concluído': return 'success';
        case 'baixa': return 'info text-dark';
        default: return 'secondary';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM - Gerenciar Chamados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .btn-detalhes { padding: 0.25rem 0.75rem; font-size: 0.875rem; }
        .btn2{
            border-radius: 50px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 py-3 mb-4 shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="gestor_dashboard.php"><i class="bi bi-gear-wide-connected"></i> SGM SENAI</a>
        
        <div class="ms-auto d-flex align-items-center">
            <span class="text-light me-3 d-none d-md-block small text-uppercase">Gestor</span>
            
            <a href="locais.php" class="btn btn-outline-light btn-sm rounded-pill me-2">
                <i class="bi bi-geo-alt"></i> Locais
            </a>
            
            <a href="gestor_dashboard.php?sair=true" class="btn btn-danger btn-sm rounded-pill">
                <i class="bi bi-box-arrow-right"></i> Sair
            </a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">Gerenciar Chamados</h2>
            <p class="text-muted">Consulte os detalhes de cada solicitação</p>
        </div>
        <a href="gestor_dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="table-container p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Solicitante</th>
                        <th>Local</th>
                        <th>Prioridade</th>
                        <th>Técnico</th>
                        <th>Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($chamados as $chamado): ?>
                    <tr>
                        <td class="fw-bold">#<?php echo $chamado['id']; ?></td>
                        <td><?php echo $chamado['solicitante']; ?></td>
                        <td><?php echo $chamado['local']; ?></td>
                        <td>
                            <span class="badge bg-<?php echo getBadgeColor($chamado['prioridade']); ?>">
                                <?php echo $chamado['prioridade']; ?>
                            </span>
                        </td>
                        <td><?php echo $chamado['tecnico']; ?></td>
                        <td>
                            <span class="badge rounded-pill bg-<?php echo getBadgeColor($chamado['status']); ?>">
                                <?php echo $chamado['status']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="gestor_detalhes.php?id=<?php echo $chamado['id']; ?>" class="btn btn-secondary btn2">
                                <i class="bi bi-eye-fill me-1"></i> Detalhes
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>