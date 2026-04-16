<?php
require_once 'sistema/conexao.php';
require_once 'sistema/sessao.php';

if (estaLogado()) { header("Location: index.php"); exit(); }

$erro = ''; $sucesso = '';
$campos = ['nome'=>'','email'=>'','telefone'=>'','cpf'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $senha    = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma_senha'] ?? '';
    $telefone = trim($_POST['telefone'] ?? '');
    $cpf      = preg_replace('/\D/', '', trim($_POST['cpf'] ?? ''));
    $campos   = ['nome'=>$nome,'email'=>$email,'telefone'=>$telefone,'cpf'=>$_POST['cpf']??''];
    $erros    = [];

    if (strlen($nome) < 3)                         $erros[] = "Nome deve ter pelo menos 3 caracteres.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = "E-mail inválido.";
    if (strlen($senha) < 6)                        $erros[] = "A senha deve ter pelo menos 6 caracteres.";
    if ($senha !== $confirma)                       $erros[] = "As senhas não coincidem.";
    if ($cpf && strlen($cpf) !== 11)               $erros[] = "CPF inválido. Informe os 11 dígitos.";

    if (empty($erros)) {
        $stmt = $pdo->prepare("SELECT id FROM clientes WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) $erros[] = "Este e-mail já está cadastrado.";

        if ($cpf) {
            $stmt = $pdo->prepare("SELECT id FROM clientes WHERE cpf = ?");
            $stmt->execute([$cpf]);
            if ($stmt->rowCount() > 0) $erros[] = "Este CPF já está cadastrado.";
        }
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare("INSERT INTO clientes (nome, email, senha, telefone, cpf) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$nome, $email, password_hash($senha, PASSWORD_BCRYPT), $telefone, $cpf ?: null])) {
            $sucesso = "Cadastro realizado com sucesso! <a href='login.php'>Clique aqui para entrar</a>.";
            $campos  = ['nome'=>'','email'=>'','telefone'=>'','cpf'=>''];
        } else {
            $erros[] = "Erro ao realizar cadastro. Tente novamente.";
        }
    }

    if (!empty($erros)) $erro = implode('<br>', $erros);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Destino Certo Turismo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><div class="container"><nav>
    <a href="index.php" class="logo">Destino Certo Turismo</a>
    <ul class="nav-links">
        <li><a href="index.php">Início</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="cadastro.php">Cadastro</a></li>
    </ul>
</nav></div></header>

<main class="container">
    <div class="form-container" style="max-width:480px;">
        <h2 style="text-align:center;margin-bottom:20px;">Criar Nova Conta</h2>

        <?php if ($erro): ?>
            <div class="alerta alerta-danger"><?php echo $erro; ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="alerta alerta-success"><?php echo $sucesso; ?></div>
        <?php endif; ?>

        <form action="cadastro.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome Completo <span class="obrigatorio">*</span></label>
                <input type="text" name="nome" id="nome" class="form-control" value="<?php echo htmlspecialchars($campos['nome']); ?>" minlength="3" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail <span class="obrigatorio">*</span></label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($campos['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="cpf">CPF</label>
                <input type="text" name="cpf" id="cpf" class="form-control" placeholder="000.000.000-00" maxlength="14" value="<?php echo htmlspecialchars($campos['cpf']); ?>">
            </div>
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" name="telefone" id="telefone" class="form-control" placeholder="(00) 00000-0000" maxlength="16" value="<?php echo htmlspecialchars($campos['telefone']); ?>">
            </div>
            <div class="form-group">
                <label for="senha">Senha <span class="obrigatorio">*</span></label>
                <input type="password" name="senha" id="senha" class="form-control" minlength="6" required>
                <small style="color:#666;">Mínimo 6 caracteres.</small>
            </div>
            <div class="form-group">
                <label for="confirma_senha">Confirmar Senha <span class="obrigatorio">*</span></label>
                <input type="password" name="confirma_senha" id="confirma_senha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
        </form>
        <p style="text-align:center;margin-top:15px;">Já tem uma conta? <a href="login.php">Acesse aqui</a></p>
    </div>
</main>
<script src="js/main.js"></script>
</body>
</html>
