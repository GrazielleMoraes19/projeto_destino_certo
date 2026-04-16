<?php
require_once '../sistema/conexao.php';
require_once '../sistema/sessao.php';
exigeAdmin();

$mensagem = ''; $tipo_mensagem = '';

// Atualizar status
if (isset($_GET['status'], $_GET['id'])) {
    $id     = (int)$_GET['id'];
    $status = $_GET['status'];
    if (in_array($status, ['confirmada','cancelada','pendente'])) {
        // Se cancelando, devolve vagas
        if ($status === 'cancelada') {
            $stmt = $pdo->prepare("SELECT pacote_id, num_passageiros, status FROM reservas WHERE id = ?");
            $stmt->execute([$id]);
            $r = $stmt->fetch();
            if ($r && $r['status'] !== 'cancelada') {
                $pdo->prepare("UPDATE pacotes SET vagas = vagas + ? WHERE id = ?")->execute([$r['num_passageiros'], $r['pacote_id']]);
            }
        }
        $pdo->prepare("UPDATE reservas SET status = ? WHERE id = ?")->execute([$status, $id]);
        $mensagem = "Status atualizado para '$status'."; $tipo_mensagem = "success";
    }
}

// Excluir
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $pdo->prepare("DELETE FROM reservas WHERE id = ?")->execute([$id]);
    $mensagem = "Reserva excluída."; $tipo_mensagem = "success";
}

// Filtro de status
$filtro_status = $_GET['filtro'] ?? '';
$sql = "SELECT r.*, c.nome AS cliente_nome, c.email AS cliente_email, p.destino, p.preco
        FROM reservas r
        JOIN clientes c ON r.cliente_id = c.id
        JOIN pacotes p ON r.pacote_id = p.id";
if ($filtro_status && in_array($filtro_status, ['pendente','confirmada','cancelada'])) {
    $sql .= " WHERE r.status = '$filtro_status'";
}
$sql .= " ORDER BY r.data_reserva DESC";
$reservas = $pdo->query($sql)->fetchAll();

// Totais para resumo
$totais = $pdo->query("SELECT status, COUNT(*) as qtd, SUM(valor_total) as total FROM reservas GROUP BY status")->fetchAll(PDO::FETCH_ASSOC);
$resumo = [];
foreach ($totais as $t) $resumo[$t['status']] = $t;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Reservas - Admin</title>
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
        <a href="reservas.php" style="background:rgba(255,255,255,.1);">Visualizar Reservas</a>
        <a href="clientes.php">Clientes</a>
    </aside>

    <main class="main-content">
        <h1>Gerenciar Reservas</h1>

        <?php if ($mensagem): ?>
            <div class="alerta alerta-<?php echo $tipo_mensagem; ?>"><?php echo $mensagem; ?></div>
        <?php endif; ?>

        <!-- Resumo -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;margin:20px 0;">
            <div style="background:white;padding:15px;border-radius:8px;border-left:4px solid var(--warning);">
                <p style="color:#666;font-size:.85rem;">Pendentes</p>
                <p style="font-size:1.8rem;font-weight:bold;"><?php echo $resumo['pendente']['qtd'] ?? 0; ?></p>
                <p style="color:#666;font-size:.8rem;"><?php echo formatarPreco($resumo['pendente']['total'] ?? 0); ?></p>
            </div>
            <div style="background:white;padding:15px;border-radius:8px;border-left:4px solid var(--success);">
                <p style="color:#666;font-size:.85rem;">Confirmadas</p>
                <p style="font-size:1.8rem;font-weight:bold;"><?php echo $resumo['confirmada']['qtd'] ?? 0; ?></p>
                <p style="color:#666;font-size:.8rem;"><?php echo formatarPreco($resumo['confirmada']['total'] ?? 0); ?></p>
            </div>
            <div style="background:white;padding:15px;border-radius:8px;border-left:4px solid var(--danger);">
                <p style="color:#666;font-size:.85rem;">Canceladas</p>
                <p style="font-size:1.8rem;font-weight:bold;"><?php echo $resumo['cancelada']['qtd'] ?? 0; ?></p>
                <p style="color:#666;font-size:.8rem;"><?php echo formatarPreco($resumo['cancelada']['total'] ?? 0); ?></p>
            </div>
        </div>

        <!-- Filtro -->
        <div style="margin-bottom:15px;">
            <a href="reservas.php" class="btn <?php echo !$filtro_status ? 'btn-primary' : ''; ?>" style="margin-right:5px;<?php echo $filtro_status ? 'background:#eee;color:#333;' : ''; ?>">Todas</a>
            <a href="reservas.php?filtro=pendente" class="btn" style="background:var(--warning);color:#000;margin-right:5px;">Pendentes</a>
            <a href="reservas.php?filtro=confirmada" class="btn btn-success" style="margin-right:5px;">Confirmadas</a>
            <a href="reservas.php?filtro=cancelada" class="btn btn-danger">Canceladas</a>
        </div>

        <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Cliente</th><th>Pacote</th>
                    <th>Pax</th><th>Valor Total</th><th>Data Pedido</th>
                    <th>Status</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reservas)): ?>
                    <tr><td colspan="8" style="text-align:center;padding:20px;color:#666;">Nenhuma reserva encontrada.</td></tr>
                <?php else: ?>
                <?php foreach ($reservas as $r): ?>
                <tr>
                    <td>#<?php echo $r['id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($r['cliente_nome']); ?></strong><br>
                        <small><?php echo htmlspecialchars($r['cliente_email']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($r['destino']); ?></td>
                    <td style="text-align:center;"><?php echo $r['num_passageiros']; ?></td>
                    <td><?php echo formatarPreco($r['valor_total']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($r['data_reserva'])); ?></td>
                    <td><span class="status-badge status-<?php echo $r['status']; ?>"><?php echo ucfirst($r['status']); ?></span></td>
                    <td style="white-space:nowrap;">
                        <?php if ($r['status'] === 'pendente'): ?>
                            <a href="reservas.php?status=confirmada&id=<?php echo $r['id']; ?>" class="btn btn-success" style="padding:4px 8px;font-size:.75rem;">Confirmar</a>
                            <a href="reservas.php?status=cancelada&id=<?php echo $r['id']; ?>" class="btn btn-danger" style="padding:4px 8px;font-size:.75rem;">Cancelar</a>
                        <?php elseif ($r['status'] === 'confirmada'): ?>
                            <a href="reservas.php?status=cancelada&id=<?php echo $r['id']; ?>" class="btn btn-danger" onclick="return confirm('Cancelar esta reserva confirmada?')" style="padding:4px 8px;font-size:.75rem;">Cancelar</a>
                        <?php else: ?>
                            <a href="reservas.php?excluir=<?php echo $r['id']; ?>" class="btn btn-danger" onclick="return confirm('Excluir permanentemente?')" style="padding:4px 8px;font-size:.75rem;">Excluir</a>
                        <?php endif; ?>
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
