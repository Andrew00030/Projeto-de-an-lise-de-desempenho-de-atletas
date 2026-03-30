<?php
include 'config.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM atletas WHERE id = ?");
$stmt->execute([$id]);
$atleta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$atleta) {
    header('Location: index.php');
    exit;
}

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

    $stmt = $pdo->prepare("UPDATE atletas SET nome=?, esporte=?, idade=?, peso=?, altura=?, velocidade_max=?, forca_max=?, resistencia=?, tempo_100m=? WHERE id=?");
    $stmt->execute([$nome, $esporte, $idade, $peso, $altura, $velocidade_max, $forca_max, $resistencia, $tempo_100m, $id]);
    
    header('Location: index.php?success=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Atleta - <?php echo htmlspecialchars($atleta['nome']); ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1><i class="fas fa-user-edit"></i> Editar Atleta</h1>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Voltar</a>
        </header>

        <form method="POST" class="form-container">
            <!-- Mesmo formulário do create.php, mas com valores preenchidos -->
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nome Completo</label>
                    <input type="text" name="nome" value="<?php echo htmlspecialchars($atleta['nome']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-running"></i> Esporte</label>
                    <select name="esporte" required>
                        <option value="Atletismo" <?php echo $atleta['esporte']=='Atletismo'?'selected':'';?>>Atletismo</option>
                        <option value="Natação" <?php echo $atleta['esporte']=='Natação'?'selected':'';?>>Natação</option>
                        <option value="Ciclismo" <?php echo $atleta['esporte']=='Ciclismo'?'selected':'';?>>Ciclismo</option>
                        <option value="Futebol" <?php echo $atleta['esporte']=='Futebol'?'selected':'';?>>Futebol</option>
                        <option value="Basquete" <?php echo $atleta['esporte']=='Basquete'?'selected':'';?>>Basquete</option>
                        <option value="Vôlei" <?php echo $atleta['esporte']=='Vôlei'?'selected':'';?>>Vôlei</option>
                    </select>
                </div>

                <!-- Resto dos campos com valores preenchidos -->
                <div class="form-group">
                    <label><i class="fas fa-birthday-cake"></i> Idade</label>
                    <input type="number" name="idade" value="<?php echo $atleta['idade']; ?>" min="15" max="50" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-weight-hanging"></i> Peso (kg)</label>
                    <input type="number" name="peso" value="<?php echo $atleta['peso']; ?>" step="0.1" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-ruler-vertical"></i> Altura (m)</label>
                    <input type="number" name="altura" value="<?php echo $atleta['altura']; ?>" step="0.01" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-tachometer-alt"></i> Velocidade Máx (km/h)</label>
                    <input type="number" name="velocidade_max" value="<?php echo $atleta['velocidade_max']; ?>" step="0.1" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-dumbbell"></i> Força Máx (kg)</label>
                    <input type="number" name="forca_max" value="<?php echo $atleta['forca_max']; ?>" step="0.1" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-heartbeat"></i> Resistência (min)</label>
                    <input type="number" name="resistencia" value="<?php echo $atleta['resistencia']; ?>" required>
                </div>

                <div class="form-group full-width">
                    <label><i class="fas fa-stopwatch"></i> Tempo 100m (mm:ss)</label>
                    <input type="time" name="tempo_100m" value="<?php echo $atleta['tempo_100m']; ?>" step="1" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Atualizar Atleta
                </button>
            </div>
        </form>
    </div>
</body>
</html>