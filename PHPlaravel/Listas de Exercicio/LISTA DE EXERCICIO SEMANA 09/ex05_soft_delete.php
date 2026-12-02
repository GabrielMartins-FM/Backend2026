
<?php
declare(strict_types=1);

require_once 'conexao.php';

// Classe responsável pelas peças
class PecasDAO
{
    public function __construct(private PDO $pdo) {}

    // Realiza a exclusão lógica da peça
    public function excluir(int $id): bool
    {
        $sql = "UPDATE pecas_industriais
                SET ativo = FALSE WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Lista somente as peças ativas
    public function listarTodos(): array
    {
        $sql = "SELECT * FROM pecas_industriais
                WHERE ativo = TRUE";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Cria o objeto DAO
$dao = new PecasDAO($pdo);

// Exemplo de exclusão da peça de ID 1
$dao->excluir(1);

// Mostra as peças que continuam ativas
print_r($dao->listarTodos());
