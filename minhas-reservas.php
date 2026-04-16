<?php
require_once 'sistema/conexao.php';
require_once 'sistema/sessao.php';
exigeLogin();

$cliente_id = $_SESSION['usuario_id'];

// Cancelar reserva pendente
if (isset($_GET['cancelar'])) {
    $reserva_id = (int)$_GET['cancelar'];

    // Busca a reserva para devolver as vagas
    $stmt = $pdo->prepare("SELECT pacote_id, num_passageiros FROM reservas WHERE id = ? AND cliente_id = ? AND status = 'pendente'");
    $stmt->execute([$reserva_id, $cliente_id]);
    $reserva = $stmt->fetch();

    if ($reserva) {
        $pdo->beginTransaction();
        try {
            $pdo->prepare("UPDATE reservas SET status = 'cancelada' WHERE id = ?")->execute([$reserva_id]);
            $pdo->prepare("UPDATE pacotes SET vagas = vagas + ? WHERE id = ?")->execute([$reserva['num_passageiros'], $reserva['pacote_id']]);
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
    header("Location: minhas-reservas.php?msg=cancelada");
    exit();
}

$stmt = $pdo->prepare("
    SELECT r.*, p.destino, p.preco, p.data_inicio, p.data_fim
    FROM reservas r
    JOIN pacotes p ON r.pacote_id = p.id
    WHERE r.cliente_id = ?
    ORDER BY r.data_reserva DESC
");
$stmt->execute([$cliente_id]);
$reservas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Reservas - Destino Certo Turismo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><div class="container"><nav>
    <a href="index.php" class="logo">Destino Certo Turismo</a>
    <ul class="nav-links">
        <li><a href="index.php">Início</a></li>
        <li><a href="minhas-reservas.php">Minhas Reservas</a></li>
        <li><a href="logout.php">Sair (<?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>)</a></li>
    </ul>
</nav></div></header>

<main class="container">
    <div style="margin:40px 0;">
        <h1>Minhas Reservas</h1>
        <p style="color:#666;margin-top:5px;">Acompanhe o status das suas solicitações de viagem.</p>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'cancelada'): ?>
            <div class="alerta alerta-success" style="margin-top:15px;">Reserva cancelada com sucesso.</div>
        <?php endif; ?>

        <?php if (empty($reservas)): ?>
            <div style="background:white;padding:40px;text-align:center;border-radius:8px;margin-top:20px;">
                <p style="font-size:1.1rem;color:#666;">Você ainda não realizou nenhuma reserva.</p>
                <a href="index.php" class="btn btn-primary" style="margin-top:15px;display:inline-block;">Explorar Pacotes</a>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;margin-top:20px;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Destino</th>
                        <th>Data da Viagem</th>
                        <th>Passageiros</th>
                        <th>Valor Total</th>
                        <th>Data do Pedido</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservas as $reserva): ?>
                    <tr>
                        <td>#<?php echo $reserva['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($reserva['destino']); ?></strong></td>
                        <td><?php echo formatarData($reserva['data_inicio']); ?> → <?php echo formatarData($reserva['data_fim']); ?></td>
                        <td style="text-align:center;"><?php echo $reserva['num_passageiros']; ?></td>
                        <td><?php echo formatarPreco($reserva['valor_total']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($reserva['data_reserva'])); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $reserva['status']; ?>">
                                <?php echo ucfirst($reserva['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($reserva['status'] === 'pendente'): ?>
                                <a href="minhas-reservas.php?cancelar=<?php echo $reserva['id']; ?>"
                                   class="btn btn-danger"
                                   onclick="return confirm('Tem certeza que deseja cancelar esta reserva?')"
                                   style="padding:5px 10px;font-size:.8rem;">Cancelar</a>
                            <?php else: ?>
                                <span style="color:#999;font-size:.85rem;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer style="background:var(--dark);color:white;padding:20px 0;text-align:center;margin-top:50px;">
    <p>&copy; <?php echo date('Y'); ?> Destino Certo Turismo. Todos os direitos reservados.</p>
</footer>
</body>
</html>
