<?php
declare(strict_types=1);

require_once 'conexao.php';

// Menu principal do programa
while (true) {
    echo "\n1 - Cadastrar ferramenta\n";
    echo "2 - Listar ferramentas\n";
    echo "3 - Sair\n";

    $opcao = readline("Escolha uma opção: ");

    if ($opcao === '1') {
        $nome = readline("Nome da ferramenta: ");
        $sku = readline("SKU da ferramenta: ");

        $sql = "INSERT INTO ferramentas (nome, sku, ativo)
                VALUES (:nome, :sku, TRUE)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':sku' => $sku
        ]);

        echo "Ferramenta cadastrada!\n";

    } elseif ($opcao === '2') {
        $sql = "SELECT * FROM ferramentas WHERE ativo = TRUE";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ferramenta) {
            echo $ferramenta['nome'] . "\n";
        }

    } elseif ($opcao === '3') {
        echo "Programa encerrado!\n";
        break;
    }
}