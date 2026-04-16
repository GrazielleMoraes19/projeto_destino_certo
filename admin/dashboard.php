<?php
require_once '../sistema/conexao.php';
require_once '../sistema/sessao.php';

exigeAdmin();

// Contagem para o dashboard
$count_pacotes = $pdo->query("SELECT COUNT(*) FROM pacotes")->fetchColumn();
$count_reservas = $pdo->query("SELECT COUNT(*) FROM reservas")->fetchColumn();
$count_clientes = $pdo->query("SELECT COUNT(*) FROM clientes WHERE is_admin = 0")->fetchColumn();

// Últimas reservas
$stmt = $pdo->query("SELECT r.*, c.nome as cliente_nome, p.destino FROM reservas r JOIN clientes c ON r.cliente_id = c.id JOIN pacotes p ON r.pacote_id = p.id ORDER BY r.data_reserva DESC LIMIT 5");
$ultimas_reservas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Destino Certo Turismo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <div class="container">
        <nav>
            <a href="../index.php" class="logo">Destino Certo Turismo - Admin</a>
            <ul class="nav-links">
                <li><a href="../index.php">Ver Site</a></li>
                <li><a href="../logout.php">Sair</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="admin-container">
    <aside class="sidebar">
        <h3>Menu</h3>
        <a href="dashboard.php" style="background: rgba(255,255,255,0.1);">Início</a>
        <a href="pacotes.php">Gerenciar Pacotes</a>
        <a href="reservas.php">Visualizar Reservas</a>
        <a href="clientes.php">Clientes</a>
    </aside>

    <main class="main-content">
        <h1>Dashboard Administrativo</h1>
        <p>Visão geral do sistema.</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0;">
            <div style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid var(--primary); box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h3>Pacotes</h3>
                <p style="font-size: 2rem;"><?php echo $count_pacotes; ?></p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid var(--success); box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h3>Reservas</h3>
                <p style="font-size: 2rem;"><?php echo $count_reservas; ?></p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid var(--warning); box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h3>Clientes</h3>
                <p style="font-size: 2rem;"><?php echo $count_clientes; ?></p>
            </div>
        </div>

        <section style="margin-top: 40px;">
            <h2>Últimas Reservas Realizadas</h2>
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Pacote</th>
                        <th>Data</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ultimas_reservas as $reserva): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reserva['cliente_nome']); ?></td>
                            <td><?php echo htmlspecialchars($reserva['destino']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($reserva['data_reserva'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $reserva['status']; ?>">
                                    <?php echo ucfirst($reserva['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</div>

</body>
</html>
