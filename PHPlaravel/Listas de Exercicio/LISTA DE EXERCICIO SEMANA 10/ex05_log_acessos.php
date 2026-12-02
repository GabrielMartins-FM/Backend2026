
<?php
declare(strict_types=1);

require_once 'conexao.php';

session_start();

// Registra as tentativas de login
function registrarTentativa(PDO $pdo, string $email, bool $sucesso): void
{
    $sql = "INSERT INTO auditoria_logins
            (email, ip, user_agent, sucesso)
            VALUES (:email, :ip, :navegador, :sucesso)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':email' => $email,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? 'Desconhecido',
        ':navegador' => $_SERVER['HTTP_USER_AGENT'] ?? 'Desconhecido',
        ':sucesso' => $sucesso
    ]);
}

// Verifica os dados do login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT * FROM usuarios WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    $sucesso = $usuario !== false &&
        password_verify($senha, $usuario['senha_hash']);

    // Salva o resultado da tentativa
    registrarTentativa($pdo, $email, $sucesso);

    if ($sucesso) {
        session_regenerate_id(true);
        $_SESSION['perfil'] = $usuario['perfil'];
        $_SESSION['email'] = $email;

        echo "Login realizado com sucesso!";
    } else {
        echo "Email ou senha incorretos!";
    }
}

// Exibe o painel somente para ADMIN
if (isset($_GET['painel'])) {
    if (($_SESSION['perfil'] ?? '') !== 'ADMIN') {
        http_response_code(403);
        exit('Acesso negado!');
    }

    // Consulta os últimos acessos
    $sql = "SELECT * FROM auditoria_logins
            ORDER BY data_hora DESC LIMIT 50";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $log) {
        echo htmlspecialchars($log['email']) . " - ";
        echo htmlspecialchars($log['ip']) . " - ";
        echo $log['sucesso'] ? "Sucesso" : "Falha";
        echo "<br>";
    }
}
?>

<h2>Login do Sistema</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit">Entrar</button>
</form>
