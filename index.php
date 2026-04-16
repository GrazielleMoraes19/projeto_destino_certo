<?php
require_once 'sistema/conexao.php';
require_once 'sistema/sessao.php';

// Filtro de destino (Extra)
$filtro = isset($_GET['destino']) ? $_GET['destino'] : '';

$query = "SELECT * FROM pacotes";
if ($filtro) {
    $query .= " WHERE destino LIKE :destino";
}
$query .= " ORDER BY data_criacao DESC";

$stmt = $pdo->prepare($query);
if ($filtro) {
    $stmt->bindValue(':destino', '%' . $filtro . '%');
}
$stmt->execute();
$pacotes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destino Certo Turismo - Sua Próxima Aventura</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container">
        <nav>
            <a href="index.php" class="logo">Destino Certo Turismo</a>
            <ul class="nav-links">
                <li><a href="index.php">Início</a></li>
                <?php if (estaLogado()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin/dashboard.php">Painel Admin</a></li>
                    <?php else: ?>
                        <li><a href="minhas-reservas.php">Minhas Reservas</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Sair (<?php echo $_SESSION['usuario_nome']; ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="cadastro.php">Cadastro</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <section style="margin: 40px 0; text-align: center;">
        <h1>Explore Nossos Pacotes de Viagem</h1>
        <p>Encontre o destino dos seus sonhos com os melhores preços.</p>
        
        <form action="index.php" method="GET" style="margin-top: 20px;">
            <input type="text" name="destino" placeholder="Para onde você quer ir?" class="form-control" style="max-width: 300px; display: inline-block;" value="<?php echo htmlspecialchars($filtro); ?>">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <?php if ($filtro): ?>
                <a href="index.php" class="btn btn-danger">Limpar</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="pacotes-grid">
        <?php if (empty($pacotes)): ?>
            <p style="grid-column: 1/-1; text-align: center;">Nenhum pacote encontrado para este destino.</p>
        <?php else: ?>
            <?php foreach ($pacotes as $pacote): ?>
                <div class="card">
                    <?php if ($pacote['imagem']): ?>
                        <img src="turismo.jpg"=<?php echo urlencode($pacote['destino']); ?>" alt="<?php echo htmlspecialchars($pacote['destino']); ?>" class="card-img">
                    <?php endif; ?>
                    <div class="card-body">
                        <h3 class="card-title"><?php echo htmlspecialchars($pacote['destino']); ?></h3>
                        <p class="card-price"><?php echo formatarPreco($pacote['preco']); ?> <span style="font-size:.85rem;color:#666;font-weight:normal;">/ pessoa</span></p>
                        <p class="card-vagas">🗓 <?php echo formatarData($pacote['data_inicio']); ?> · Vagas: <strong><?php echo $pacote['vagas'] ?? '—'; ?></strong></p>
                        <p style="margin-bottom: 15px;"><?php echo substr(htmlspecialchars($pacote['descricao']), 0, 80) . '...'; ?></p>
                        <a href="pacote-detalhes.php?id=<?php echo $pacote['id']; ?>" class="btn btn-primary btn-block">Ver Detalhes</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>

<footer style="background: var(--dark); color: white; padding: 20px 0; text-align: center; margin-top: 50px;">
    <p>&copy; 2024 Destino Certo Turismo. Todos os direitos reservados.</p>
</footer>

</body>
</html>
