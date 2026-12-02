<?php
declare(strict_types=1);

require_once 'conexao.php';

// Classe responsável pelo cadastro
class UsuarioDAO
{
    public function __construct(private PDO $pdo) {}

    // Cadastra um novo usuário
    public function cadastrar(string $nome, string $email, string $hash): bool
    {
        $sql = "INSERT INTO usuarios (nome, email, senha_hash)
                VALUES (:nome, :email, :senha)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':senha' => $hash
        ]);
    }
}

// Recebe os dados do colaborador
$nome = readline("Nome: ");
$email = readline("Email: ");
$senha = readline("Senha: ");

// Verifica a complexidade da senha
$valida = preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{8,}$/', $senha);

if (!$valida) {
    echo "Senha não atende aos requisitos!\n";
} else {
    // Gera o hash seguro
    $hash = password_hash($senha, PASSWORD_ARGON2ID);

    $dao = new UsuarioDAO($pdo);
    $dao->cadastrar($nome, $email, $hash);

    echo "Colaborador cadastrado com sucesso!\n";
}