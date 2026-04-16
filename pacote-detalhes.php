<?php
require_once 'sistema/conexao.php';
require_once 'sistema/sessao.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header("Location: index.php"); exit(); }

$stmt = $pdo->prepare("SELECT * FROM pacotes WHERE id = ? AND ativo = 1");
$stmt->execute([$id]);
$pacote = $stmt->fetch();
if (!$pacote) { header("Location: index.php"); exit(); }

$mensagem = ''; $tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reservar'])) {
    if (!estaLogado()) { header("Location: login.php"); exit(); }

    $cliente_id      = $_SESSION['usuario_id'];
    $num_passageiros = max(1, (int)($_POST['num_passageiros'] ?? 1));
    $observacoes     = trim($_POST['observacoes'] ?? '');

    // Verifica vagas disponíveis
    $stmt_vagas = $pdo->prepare("SELECT vagas FROM pacotes WHERE id = ?");
    $stmt_vagas->execute([$pacote['id']]);
    $vagas = (int)$stmt_vagas->fetchColumn();

    if ($num_passageiros > $vagas) {
        $mensagem = "Não há vagas suficientes. Vagas disponíveis: $vagas.";
        $tipo_mensagem = "danger";
    } else {
        // Verifica reserva duplicada ativa
        $check = $pdo->prepare("SELECT id FROM reservas WHERE cliente_id = ? AND pacote_id = ? AND status != 'cancelada'");
        $check->execute([$cliente_id, $pacote['id']]);
        if ($check->rowCount() > 0) {
            $mensagem = "Você já possui uma reserva ativa para este pacote.";
            $tipo_mensagem = "danger";
        } else {
            $valor_total = $pacote['preco'] * $num_passageiros;
            $pdo->beginTransaction();
            try {
                $stmt_res = $pdo->prepare("INSERT INTO reservas (cliente_id, pacote_id, num_passageiros, valor_total, observacoes, status) VALUES (?, ?, ?, ?, ?, 'pendente')");
                $stmt_res->execute([$cliente_id, $pacote['id'], $num_passageiros, $valor_total, $observacoes]);

                $pdo->prepare("UPDATE pacotes SET vagas = vagas - ? WHERE id = ?")->execute([$num_passageiros, $pacote['id']]);
                $pdo->commit();

                $mensagem = "Reserva realizada com sucesso! Aguarde a confirmação da agência.";
                $tipo_mensagem = "success";
                // Recarrega vagas atualizadas
                $pacote['vagas'] = $vagas - $num_passageiros;
            } catch (Exception $e) {
                $pdo->rollBack();
                $mensagem = "Erro ao realizar reserva. Tente novamente.";
                $tipo_mensagem = "danger";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pacote['destino']); ?> - Destino Certo Turismo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><div class="container"><nav>
    <a href="index.php" class="logo">Destino Certo Turismo</a>
    <ul class="nav-links">
        <li><a href="index.php">Início</a></li>
        <?php if (estaLogado()): ?>
            <?php if (isAdmin()): ?>
                <li><a href="admin/dashboard.php">Painel Admin</a></li>
            <?php else: ?>
                <li><a href="minhas-reservas.php">Minhas Reservas</a></li>
            <?php endif; ?>
            <li><a href="logout.php">Sair (<?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>)</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="cadastro.php">Cadastro</a></li>
        <?php endif; ?>
    </ul>
</nav></div></header>

<main class="container">
    <div style="margin:40px 0; display:flex; flex-wrap:wrap; gap:40px;">
        <div style="flex:1; min-width:280px;">
            <?php if ($pacote['imagem']): ?>
                <img src="uploads/<?php echo htmlspecialchars($pacote['imagem']); ?>"
                     alt="<?php echo htmlspecialchars($pacote['destino']); ?>"
                     style="width:100%;border-radius:8px;box-shadow:0 4px 10px rgba(0,0,0,.1);"
                     onerror="this.src='https://placehold.co/600x400/e8f4f8/0056b3?text=<?php echo urlencode($pacote['destino']); ?>'">
            <?php else: ?>
                <img src="https://placehold.co/600x400/e8f4f8/0056b3?text=<?php echo urlencode($pacote['destino']); ?>"
                     alt="Imagem do pacote" style="width:100%;border-radius:8px;">
            <?php endif; ?>

            <div style="background:white;padding:15px;border-radius:8px;margin-top:20px;border-left:4px solid var(--primary);">
                <h3 style="margin-bottom:10px;">Informações do Pacote</h3>
                <p><strong>Categoria:</strong> <?php echo ucfirst($pacote['categoria'] ?? 'nacional'); ?></p>
                <p><strong>Vagas disponíveis:</strong>
                    <span style="color:<?php echo $pacote['vagas'] > 5 ? 'var(--success)' : ($pacote['vagas'] > 0 ? 'var(--warning)' : 'var(--danger)'); ?>; font-weight:bold;">
                        <?php echo $pacote['vagas'] > 0 ? $pacote['vagas'].' vagas' : 'Esgotado'; ?>
                    </span>
                </p>
                <p><strong>Data de Início:</strong> <?php echo formatarData($pacote['data_inicio']); ?></p>
                <p><strong>Data de Fim:</strong> <?php echo formatarData($pacote['data_fim']); ?></p>
                <p><strong>Duração:</strong> <?php
                    $d1 = new DateTime($pacote['data_inicio']);
                    $d2 = new DateTime($pacote['data_fim']);
                    echo $d1->diff($d2)->days . ' dias';
                ?></p>
            </div>
        </div>

        <div style="flex:1; min-width:280px;">
            <?php if ($mensagem): ?>
                <div class="alerta alerta-<?php echo $tipo_mensagem; ?>"><?php echo $mensagem; ?></div>
            <?php endif; ?>

            <h1><?php echo htmlspecialchars($pacote['destino']); ?></h1>
            <p style="font-size:1.6rem;color:var(--success);font-weight:bold;margin:15px 0;">
                <?php echo formatarPreco($pacote['preco']); ?> <span style="font-size:1rem;color:#666;font-weight:normal;">/ pessoa</span>
            </p>

            <div style="background:white;padding:20px;border-radius:8px;margin-bottom:20px;">
                <h3>Descrição do Pacote</h3>
                <p style="margin-top:10px;line-height:1.7;"><?php echo nl2br(htmlspecialchars($pacote['descricao'])); ?></p>
            </div>

            <?php if (isAdmin()): ?>
                <div class="alerta alerta-warning">Você está logado como administrador. Use o painel para gerenciar reservas.</div>
            <?php elseif ($pacote['vagas'] <= 0): ?>
                <div class="alerta alerta-danger">Este pacote está esgotado no momento.</div>
            <?php else: ?>
                <div style="background:white;padding:20px;border-radius:8px;">
                    <h3 style="margin-bottom:15px;">Reservar este Pacote</h3>
                    <?php if (!estaLogado()): ?>
                        <p style="margin-bottom:15px;color:#666;">Faça login para realizar sua reserva.</p>
                        <a href="login.php" class="btn btn-primary btn-block" style="font-size:1.1rem;padding:12px;">Fazer Login para Reservar</a>
                    <?php else: ?>
                        <form action="pacote-detalhes.php?id=<?php echo $pacote['id']; ?>" method="POST">
                            <div class="form-group">
                                <label for="num_passageiros">Número de Passageiros</label>
                                <select name="num_passageiros" id="num_passageiros" class="form-control" onchange="calcularTotal(this)">
                                    <?php for ($i = 1; $i <= min(10, $pacote['vagas']); $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?> <?php echo $i == 1 ? 'passageiro' : 'passageiros'; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="observacoes">Observações (opcional)</label>
                                <textarea name="observacoes" id="observacoes" class="form-control" rows="3" placeholder="Necessidades especiais, preferências..."></textarea>
                            </div>
                            <div style="background:#f0f8f0;padding:12px;border-radius:4px;margin-bottom:15px;border:1px solid #c3e6cb;">
                                <strong>Total estimado: <span id="total-display"><?php echo formatarPreco($pacote['preco']); ?></span></strong>
                            </div>
                            <button type="submit" name="reservar" class="btn btn-success btn-block" style="font-size:1.1rem;padding:14px;">
                                ✓ Confirmar Reserva
                            </button>
                        </form>
                        <script>
                        const preco = <?php echo $pacote['preco']; ?>;
                        function calcularTotal(sel) {
                            const total = preco * parseInt(sel.value);
                            document.getElementById('total-display').textContent =
                                'R$ ' + total.toLocaleString('pt-BR', {minimumFractionDigits:2, maximumFractionDigits:2});
                        }
                        </script>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <a href="index.php" style="display:block;text-align:center;margin-top:20px;color:var(--secondary);">← Voltar para a lista</a>
        </div>
    </div>
</main>

<footer style="background:var(--dark);color:white;padding:20px 0;text-align:center;margin-top:50px;">
    <p>&copy; <?php echo date('Y'); ?> Destino Certo Turismo. Todos os direitos reservados.</p>
</footer>
</body>
</html>
