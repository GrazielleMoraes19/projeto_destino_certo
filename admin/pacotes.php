<?php
require_once '../sistema/conexao.php';
require_once '../sistema/sessao.php';

exigeAdmin();

$mensagem = '';
$tipo_mensagem = '';

// Excluir pacote
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM pacotes WHERE id = ?");
    if ($stmt->execute([$id])) {
        $mensagem = "Pacote excluído com sucesso!";
        $tipo_mensagem = "success";
    }
}

// Cadastrar novo pacote (Extra: Upload de Imagem)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {
    $destino = trim($_POST['destino']);
    $descricao = trim($_POST['descricao']);
    $preco = $_POST['preco'];
    $data_inicio = $_POST['data_inicio'];
    $data_fim = $_POST['data_fim'];
    $vagas = max(1, (int)($_POST['vagas'] ?? 10));
    $categoria = in_array($_POST['categoria'] ?? '', ['nacional','internacional']) ? $_POST['categoria'] : 'nacional';

    // Validações básicas
    $erros = [];
    if (empty($destino)) $erros[] = "Destino é obrigatório.";
    if ($data_fim < $data_inicio) $erros[] = "Data de fim não pode ser anterior à data de início.";

    if (!empty($erros)) {
        $mensagem = implode('<br>', $erros);
        $tipo_mensagem = "danger";
    } else {

    $imagem_nome = '';
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
        $extensoes_permitidas = ['jpg','jpeg','png','gif','webp'];
        $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        if (in_array($extensao, $extensoes_permitidas)) {
            $imagem_nome = uniqid() . '.' . $extensao;
            move_uploaded_file($_FILES['imagem']['tmp_name'], '../uploads/' . $imagem_nome);
        }
    }

    $stmt = $pdo->prepare("INSERT INTO pacotes (destino, descricao, preco, data_inicio, data_fim, vagas, categoria, imagem) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$destino, $descricao, $preco, $data_inicio, $data_fim, $vagas, $categoria, $imagem_nome])) {
        $mensagem = "Pacote cadastrado com sucesso!";
        $tipo_mensagem = "success";
    } else {
        $mensagem = "Erro ao cadastrar pacote.";
        $tipo_mensagem = "danger";
    }
    }
}

$pacotes = $pdo->query("SELECT * FROM pacotes ORDER BY data_criacao DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Pacotes - Destino Certo Turismo</title>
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
        <a href="dashboard.php">Início</a>
        <a href="pacotes.php" style="background: rgba(255,255,255,0.1);">Gerenciar Pacotes</a>
        <a href="reservas.php">Visualizar Reservas</a>
        <a href="clientes.php">Clientes</a>
    </aside>

    <main class="main-content">
        <h1>Gerenciar Pacotes de Viagem</h1>
        
        <?php if ($mensagem): ?>
            <div style="background: <?php echo ($tipo_mensagem == 'success' ? '#d4edda' : '#f8d7da'); ?>; color: <?php echo ($tipo_mensagem == 'success' ? '#155724' : '#721c24'); ?>; padding: 15px; border-radius: 4px; margin: 20px 0; border: 1px solid <?php echo ($tipo_mensagem == 'success' ? '#c3e6cb' : '#f5c6cb'); ?>;">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <section style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 40px;">
            <h2>Cadastrar Novo Pacote</h2>
            <form action="pacotes.php" method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div class="form-group">
                    <label>Destino</label>
                    <input type="text" name="destino" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Preço (R$)</label>
                    <input type="number" step="0.01" name="preco" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Data de Início</label>
                    <input type="date" name="data_inicio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Data de Fim</label>
                    <input type="date" name="data_fim" class="form-control" required>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Descrição</label>
                    <textarea name="descricao" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Vagas Disponíveis</label>
                    <input type="number" name="vagas" class="form-control" min="1" value="10" required>
                </div>
                <div class="form-group">
                    <label>Categoria</label>
                    <select name="categoria" class="form-control">
                        <option value="nacional">Nacional</option>
                        <option value="internacional">Internacional</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Imagem do Pacote</label>
                    <input type="file" name="imagem" class="form-control" accept="image/*">
                    <small style="color:#666;">Formatos aceitos: JPG, PNG, GIF, WEBP</small>
                </div>
                <div class="form-group" style="display: flex; align-items: flex-end;">
                    <button type="submit" name="cadastrar" class="btn btn-primary btn-block">Salvar Pacote</button>
                </div>
            </form>
        </section>

        <section>
            <h2>Pacotes Cadastrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Destino</th>
                        <th>Preço</th>
                        <th>Vagas</th>
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pacotes as $pacote): ?>
                        <tr>
                            <td>
                                <img src="<?php echo $pacote['imagem'] ? '../uploads/'.htmlspecialchars($pacote['imagem']) : 'https://placehold.co/60x40/e8f4f8/0056b3?text='.urlencode($pacote['destino']); ?>"
                                     alt="<?php echo htmlspecialchars($pacote['destino']); ?>"
                                     style="width:60px;height:40px;object-fit:cover;border-radius:4px;"
                                     onerror="this.src='https://placehold.co/60x40/e8f4f8/0056b3?text=<?php echo urlencode($pacote[\'destino\']); ?>'">
                            </td>
                            <td><?php echo htmlspecialchars($pacote['destino']); ?></td>
                            <td><?php echo formatarPreco($pacote['preco']); ?></td>
                            <td style="text-align:center;">
                                <span style="background:<?php echo $pacote['vagas'] > 5 ? '#d4edda' : ($pacote['vagas'] > 0 ? '#fff3cd' : '#f8d7da'); ?>;color:<?php echo $pacote['vagas'] > 5 ? '#155724' : ($pacote['vagas'] > 0 ? '#856404' : '#721c24'); ?>;padding:2px 8px;border-radius:12px;font-size:.85rem;font-weight:600;">
                                    <?php echo $pacote['vagas']; ?>
                                </span>
                            </td>
                            <td><?php echo formatarData($pacote['data_inicio']); ?></td>
                            <td><?php echo formatarData($pacote['data_fim']); ?></td>
                            <td>
                                <a href="pacotes.php?excluir=<?php echo $pacote['id']; ?>" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este pacote?')" style="padding: 5px 10px; font-size: 0.8rem;">Excluir</a>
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
