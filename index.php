<?php
include 'config.php';

$stmt = $pdo->query("SELECT * FROM atletas ORDER BY data_cadastro DESC");
$atletas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análise de Desempenho - Atletas</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><i class="fas fa-dumbbell"></i> Análise de Desempenho de Atletas</h1>
            <a href="create.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Novo Atleta
            </a>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <div>
                    <h3><?php echo count($atletas); ?></h3>
                    <span>Total de Atletas</span>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="performance-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Esporte</th>
                        <th>Idade</th>
                        <th>Peso (kg)</th>
                        <th>Vel. Máx (km/h)</th>
                        <th>Força Máx (kg)</th>
                        <th>100m</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($atletas as $atleta): ?>
                    <tr>
                        <td>
                            <div class="atleta-info">
                                <strong><?php echo htmlspecialchars($atleta['nome']); ?></strong>
                                <small><?php echo date('d/m/Y', strtotime($atleta['data_cadastro'])); ?></small>
                            </div>
                        </td>
                        <td><span class="sport-tag"><?php echo htmlspecialchars($atleta['esporte']); ?></span></td>
                        <td><?php echo $atleta['idade']; ?> anos</td>
                        <td><?php echo $atleta['peso']; ?></td>
                        <td class="highlight"><?php echo $atleta['velocidade_max']; ?></td>
                        <td class="highlight"><?php echo $atleta['forca_max']; ?></td>
                        <td><?php echo $atleta['tempo_100m']; ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit.php?id=<?php echo $atleta['id']; ?>" class="btn btn-edit" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $atleta['id']; ?>" 
                                   class="btn btn-delete" 
                                   onclick="return confirm('Confirma exclusão do atleta?')"
                                   title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>