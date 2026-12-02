<?php
declare(strict_types=1);

session_start();

// Senha de demonstração
$hashCorreto = password_hash('Senha123!', PASSWORD_ARGON2ID);

// Inicializa as tentativas
$_SESSION['tentativas_login'] ??= 0;
$_SESSION['bloqueado_ate'] ??= 0;

$mensagem = '';

// Verifica se existe bloqueio ativo
$tempo = $_SESSION['bloqueado_ate'] - time();

if ($tempo > 0) {
    $mensagem = "Aguarde $tempo segundos para tentar novamente.";
} else {
    $_SESSION['bloqueado_ate'] = 0;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $senha = $_POST['senha'] ?? '';

        // Verifica a senha informada
        if (password_verify($senha, $hashCorreto)) {
            $_SESSION['tentativas_login'] = 0;
            $_SESSION['bloqueado_ate'] = 0;
            $mensagem = "Login realizado com sucesso!";
        } else {
            $_SESSION['tentativas_login']++;

            if ($_SESSION['tentativas_login'] >= 3) {
                $_SESSION['bloqueado_ate'] = time() + 60;
                $mensagem = "Muitas tentativas! Aguarde 60 segundos.";
            } else {
                $mensagem = "Senha incorreta!";
            }
        }
    }
}
?>

<h2>Login do Sistema</h2>

<p><?= htmlspecialchars($mensagem) ?></p>

<?php if ($_SESSION['bloqueado_ate'] <= time()): ?>
    <form method="POST">
        <input type="password" name="senha" placeholder="Digite sua senha">
        <button type="submit">Entrar</button>
    </form>
<?php endif; ?>