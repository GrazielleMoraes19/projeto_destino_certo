<?php
require_once '../sistema/conexao.php';
require_once '../sistema/sessao.php';
exigeAdmin();

$clientes = $pdo->query("
    SELECT c.*, COUNT(r.id) AS total_reservas
    FROM clientes c
    LEFT JOIN reservas r ON c.id = r.cliente_id
    WHERE c.is_admin = 0
    GROUP BY c.id
    ORDER BY c.data_cadastro DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><div class="container"><nav>
    <a href="../index.php" class="logo">Destino Certo - Admin</a>
    <ul class="nav-links">
        <li><a href="../index.php">Ver Site</a></li>
        <li><a href="../logout.php">Sair</a></li>
    </ul>
</nav></div></header>

<div class="admin-container">
    <aside class="sidebar">
        <h3>Menu</h3>
        <a href="dashboard.php">Início</a>
        <a href="pacotes.php">Gerenciar Pacotes</a>
        <a href="reservas.php">Visualizar Reservas</a>
        <a href="clientes.php" style="background:rgba(255,255,255,.1);">Clientes</a>
    </aside>

    <main class="main-content">
        <h1>Clientes Cadastrados</h1>
        <p style="color:#666;margin:5px 0 20px;">Total: <strong><?php echo count($clientes); ?></strong> clientes.</p>

        <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Nome</th><th>E-mail</th>
                    <th>Telefone</th><th>CPF</th><th>Cadastro</th><th>Reservas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($clientes)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:20px;color:#666;">Nenhum cliente cadastrado ainda.</td></tr>
                <?php else: ?>
                <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?php echo $c['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($c['nome']); ?></strong></td>
                    <td><?php echo htmlspecialchars($c['email']); ?></td>
                    <td><?php echo htmlspecialchars($c['telefone'] ?: '—'); ?></td>
                    <td><?php echo htmlspecialchars($c['cpf'] ?: '—'); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($c['data_cadastro'])); ?></td>
                    <td style="text-align:center;">
                        <span style="background:#e8f4f8;color:#0056b3;padding:3px 8px;border-radius:4px;font-size:.85rem;">
                            <?php echo $c['total_reservas']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
        </div>
    </main>
</div>
</body>
</html>
