<?php
include 'config.php';

if ($_POST) {
    $nome = $_POST['nome'];
    $esporte = $_POST['esporte'];
    $idade = $_POST['idade'];
    $peso = $_POST['peso'];
    $altura = $_POST['altura'];
    $velocidade_max = $_POST['velocidade_max'];
    $forca_max = $_POST['forca_max'];
    $resistencia = $_POST['resistencia'];
    $tempo_100m = $_POST['tempo_100m'];

    $stmt = $pdo->prepare("INSERT INTO atletas (nome, esporte, idade, peso, altura, velocidade_max, forca_max, resistencia, tempo_100m) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $esporte, $idade, $peso, $altura, $velocidade_max, $forca_max, $resistencia, $tempo_100m]);
    
    header('Location: index.php?success=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Atleta - Análise de Desempenho</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><i class="fas fa-user-plus"></i> Novo Atleta</h1>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Voltar</a>
        </header>

        <form method="POST" class="form-container">
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nome Completo</label>
                    <input type="text" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-running"></i> Esporte</label>
                    <select name="esporte" required>
                        <option value="">Selecione...</option>
                        <option value="Atletismo">Atletismo</option>
                        <option value="Natação">Natação</option>
                        <option value="Ciclismo">Ciclismo</option>
                        <option value="Futebol">Futebol</option>
                        <option value="Basquete">Basquete</option>
                        <option value="Vôlei">Vôlei</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-birthday-cake"></i> Idade</label>
                    <input type="number" name="idade" min="15" max="50" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-weight-hanging"></i> Peso (kg)</label>
                    <input type="number" name="peso" step="0.1" min="40" max="150" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-ruler-vertical"></i> Altura (m)</label>
                    <input type="number" name="altura" step="0.01" min="1.50" max="2.20" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-tachometer-alt"></i> Velocidade Máx (km/h)</label>
                    <input type="number" name="velocidade_max" step="0.1" min="20" max="50" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-dumbbell"></i> Força Máx (kg)</label>
                    <input type="number" name="forca_max" step="0.1" min="50" max="500" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-heartbeat"></i> Resistência (min)</label>
                    <input type="number" name="resistencia" min="10" max="120" required>
                </div>

                <div class="form-group full-width">
                    <label><i class="fas fa-stopwatch"></i> Tempo 100m (mm:ss)</label>
                    <input type="time" name="tempo_100m" step="1" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Salvar Atleta
                </button>
            </div>
        </form>
    </div>
</body>
</html>