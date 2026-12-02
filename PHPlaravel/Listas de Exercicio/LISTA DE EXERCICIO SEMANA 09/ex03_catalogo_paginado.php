<?php
declare(strict_types=1);

require_once 'conexao.php';

// Recebe o número da página
$pagina = max(1, (int) ($_GET['p'] ?? 1));

// Calcula o deslocamento
$offset = ($pagina - 1) * 5;

// Consulta as peças do catálogo
$sql = "SELECT * FROM pecas_industriais
        LIMIT :limite OFFSET :offset";

$stmt = $pdo->prepare($sql);

// Vincula os valores como inteiros
$stmt->bindValue(':limite', 5, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

// Exibe as peças encontradas
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $peca) {
    echo $peca['nome'] . "\n";
}