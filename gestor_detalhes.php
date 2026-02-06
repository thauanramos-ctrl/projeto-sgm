<?php
session_start();

// Simulação de captura do ID via URL
$id_chamado = isset($_GET['id']) ? $_GET['id'] : '---';

// Dados simulados do chamado
$chamado = [
    "id" => $id_chamado,
    "solicitante" => "João Silva",
    "email" => "joao.silva@senai.br",
    "local" => "Laboratório 03",
    "equipamento" => "Ar Condicionado",
    "descricao" => "O aparelho está ligando, mas não refrigera o ambiente. Apresenta um ruído estranho na unidade externa.",
    "data_abertura" => "06/02/2026 09:30",
    "status" => "Aberto",
    "fotos" => ["https://via.placeholder.com/150", "https://via.placeholder.com/150"] 
];

// Lógica de processamento do formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sucesso = true;
    $msg_sucesso = isset($_POST['reabrir_chamado']) ? "Chamado reaberto com sucesso!" : "Chamado atualizado com sucesso!";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM - Triagem de Chamado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #e9ecef; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-custom { border-radius: 12px; border: 1px solid #dee2e6; background-color: #ffffff; }
        .card-header-gray { background-color: #343a40; color: #ffffff; border-radius: 12px 12px 0 0 !important; }
        .info-label { font-weight: bold; color: #495057; font-size: 0.85rem; text-transform: uppercase; }
        .info-valor { font-size: 1rem; color: #212529; margin-bottom: 15px; }
        .foto-container { width: 100%; height: 120px; background-color: #ced4da; border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 2px dashed #adb5bd; }
        .foto-container img { width: 100%; height: 100%; object-fit: cover; }
        .bg-detalhes-texto { background-color: #f1f3f5; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 py-3 mb-4 shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="gestor_dashboard.php"><i class="bi bi-gear-wide-connected"></i> SGM SENAI</a>
        <div class="ms-auto d-flex align-items-center">
            <a href="locais.php" class="btn btn-outline-light btn-sm rounded-pill me-2">Locais</a>
            <a href="gestor_dashboard.php?sair=true" class="btn btn-outline-danger btn-sm rounded-pill">Sair</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card card-custom shadow-sm h-100">
                <div class="card-header card-header-gray py-3">
                    <h5 class="m-0 fw-bold"><i class="bi bi-search me-2"></i>Detalhes do Chamado</h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="row">
                        <div class="col-6">
                            <p class="info-label">ID</p>
                            <p class="info-valor">#<?php echo $chamado['id']; ?></p>
                        </div>
                        <div class="col-6 text-end">
                            <p class="info-label">Status</p>
                            <p class="info-valor"><span class="badge bg-dark"><?php echo $chamado['status']; ?></span></p>
                        </div>
                        <div class="col-12">
                            <p class="info-label">Solicitante</p>
                            <p class="info-valor"><?php echo $chamado['solicitante']; ?></p>
                        </div>
                        <div class="col-12">
                            <p class="info-label">Descrição</p>
                            <div class="p-3 bg-detalhes-texto rounded border mb-3">
                                <?php echo $chamado['descricao']; ?>
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <p class="info-label">Evidências (Fotos)</p>
                            <div class="row g-2">
                                <?php foreach($chamado['fotos'] as $foto): ?>
                                <div class="col-4">
                                    <div class="foto-container">
                                        <img src="img/01.webp" alt="                            ">
                                        <i class="bi bi-image text-secondary"></i>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <div class="col-4">
                                    <div class="foto-container">
                                        <i class="bi bi-plus-lg text-secondary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-auto pt-3 border-top">
                        <form action="" method="POST">
                            <button type="submit" name="reabrir_chamado" class="btn btn-outline-dark w-100 fw-bold">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Reabrir este Chamado
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-custom shadow-sm h-100">
                <div class="card-header card-header-gray py-3">
                    <h5 class="m-0 fw-bold"><i class="bi bi-person-gear me-2"></i>Ação do Gestor</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($sucesso)): ?>
                        <div class="alert alert-dark alert-dismissible fade show" role="alert">
                            <?php echo $msg_sucesso; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Técnico Responsável</label>
                            <select class="form-select bg-light" name="tecnico" required>
                                <option value="" selected disabled>Selecionar técnico...</option>
                                <option value="1">Carlos Eduardo (Elétrica)</option>
                                <option value="2">Ana Paula (Mecânica)</option>
                                <option value="3">Pieto Cueio (tecnico)</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary">Prioridade</label>
                                <select class="form-select bg-light" name="prioridade">
                                    <option value="Baixa">Baixa</option>
                                    <option value="Média">Média</option>
                                    <option value="Alta">Alta</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary">Previsão</label>
                                <input type="date" class="form-control bg-light" name="data_prevista">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Observações de Triagem</label>
                            <textarea class="form-control bg-light" rows="5" placeholder="Instruções para o técnico..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark fw-bold py-2">
                                <i class="bi bi-check2-circle me-2"></i>Confirmar Atribuição
                            </button>
                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>