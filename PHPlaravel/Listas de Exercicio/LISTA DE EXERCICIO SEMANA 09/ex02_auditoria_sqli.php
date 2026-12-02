<?php
declare(strict_types=1);

require_once 'conexao.php';

// Busca vulnerável, que junta o texto diretamente na SQL
function buscarVulneravel(PDO $pdo, string $termo): void
{
    $sql = "SELECT * FROM ferramentas WHERE nome = '$termo'";
    $resultado = $pdo->query($sql);

    echo "Busca vulnerável: " . $resultado->rowCount() . " resultados\n";
}

// Busca protegida utilizando parâmetro
function buscarProtegido(PDO $pdo, string $termo): void
{
    $sql = "SELECT * FROM ferramentas WHERE nome = :nome";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nome' => $termo]);

    echo "Busca protegida: " . $stmt->rowCount() . " resultados\n";
}

// Teste das duas consultas
$termo = "' OR '1'='1";

buscarVulneravel($pdo, $termo);
buscarProtegido($pdo, $termo);