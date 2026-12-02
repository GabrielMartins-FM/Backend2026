<?php
declare(strict_types=1);

require_once 'conexao.php';

// Classe responsável pelas movimentações
class EstoqueDAO
{
    public function __construct(private PDO $pdo) {}

    public function registrarMovimentacao(
        int $pecaId,
        int $quantidade,
        string $tipo
    ): bool {
        try {
            $this->pdo->beginTransaction();

            $sql = "SELECT quantidade FROM pecas_industriais
                    WHERE id = :id FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $pecaId]);
            $saldo = $stmt->fetchColumn();

            if ($saldo === false || $quantidade <= 0) {
                $this->pdo->rollBack();
                return false;
            }

            $novoSaldo = $tipo === 'entrada'
                ? (int) $saldo + $quantidade
                : (int) $saldo - $quantidade;

            if (!in_array($tipo, ['entrada', 'saida'], true)
                || $novoSaldo < 0) {
                $this->pdo->rollBack();
                return false;
            }

            $sql = "UPDATE pecas_industriais
                    SET quantidade = :quantidade WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':quantidade' => $novoSaldo,
                ':id' => $pecaId
            ]);

            $this->pdo->commit();
            return true;

        } catch (Throwable $erro) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }
}