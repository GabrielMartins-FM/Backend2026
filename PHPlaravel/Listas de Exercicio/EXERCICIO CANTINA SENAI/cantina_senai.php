
<?php
declare(strict_types=1);

// Lista de produtos disponíveis
$produtos = [
    1 => ["nome" => "Coxinha", "preco" => 6.00, "estoque" => 10],
    2 => ["nome" => "Suco", "preco" => 5.00, "estoque" => 8],
    3 => ["nome" => "Sanduíche", "preco" => 12.00, "estoque" => 5],
    4 => ["nome" => "Bolo", "preco" => 7.50, "estoque" => 6]
];

$pedido = [];
$opcao = 0;

// Menu principal
do {
    echo "\n===== CANTINA SENAI =====\n";
    echo "1 - Listar produtos\n";
    echo "2 - Adicionar produto ao pedido\n";
    echo "3 - Exibir resumo do pedido\n";
    echo "4 - Finalizar compra\n";
    echo "0 - Sair sem finalizar\n";

    $opcao = (int) readline("Escolha uma opção: ");

    // Identifica a opção escolhida
    $acao = match ($opcao) {
        1 => "listar",
        2 => "adicionar",
        3 => "resumo",
        4 => "finalizar",
        0 => "sair",
        default => "invalida"
    };

    // Executa a ação escolhida
    if ($acao === "listar") {

        foreach ($produtos as $codigo => $produto) {
            echo "$codigo - {$produto['nome']}";
            echo " | R$ " . number_format($produto['preco'], 2, ',', '.');
            echo " | Estoque: {$produto['estoque']}\n";
        }

    } elseif ($acao === "adicionar") {

        $codigo = (int) readline("Código do produto: ");

        // Verifica se o produto existe
        if (!isset($produtos[$codigo])) {
            echo "Produto não encontrado!\n";
            continue;
        }

        // Solicita uma quantidade válida
        $quantidade = 0;

        while (
            $quantidade <= 0 ||
            $quantidade > $produtos[$codigo]['estoque']
        ) {
            $quantidade = (int) readline("Quantidade desejada: ");

            if ($quantidade <= 0) {
                echo "Digite uma quantidade maior que zero!\n";
            } elseif ($quantidade > $produtos[$codigo]['estoque']) {
                echo "Estoque insuficiente! Disponível: ";
                echo $produtos[$codigo]['estoque'] . "\n";
            }
        }

        // Atualiza o estoque
        $produtos[$codigo]['estoque'] -= $quantidade;

        // Adiciona o produto ao pedido
        if (isset($pedido[$codigo])) {
            $pedido[$codigo]['quantidade'] += $quantidade;
        } else {
            $pedido[$codigo] = [
                "nome" => $produtos[$codigo]['nome'],
                "preco" => $produtos[$codigo]['preco'],
                "quantidade" => $quantidade
            ];
        }

        echo "Produto adicionado ao pedido!\n";

    } elseif ($acao === "resumo") {

        if (empty($pedido)) {
            echo "Nenhum produto foi adicionado.\n";
        } else {

            echo "\n===== RESUMO DO PEDIDO =====\n";

            foreach ($pedido as $item) {
                $subtotal = $item['preco'] * $item['quantidade'];

                echo "Produto: {$item['nome']}\n";
                echo "Quantidade: {$item['quantidade']}\n";
                echo "Preço unitário: R$ " . number_format($item['preco'], 2, ',', '.') . "\n";
                echo "Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . "\n\n";
            }

            // Calcula o total utilizando FOR
            $itens = array_values($pedido);
            $total = 0;

            for ($i = 0; $i < count($itens); $i++) {
                $total += $itens[$i]['preco'] * $itens[$i]['quantidade'];
            }

            echo "Total da compra: R$ " . number_format($total, 2, ',', '.') . "\n";
        }

    } elseif ($acao === "finalizar") {

        if (empty($pedido)) {
            echo "Adicione algum produto antes de finalizar!\n";
            continue;
        }

        // Calcula o valor total
        $itens = array_values($pedido);
        $total = 0;

        for ($i = 0; $i < count($itens); $i++) {
            $total += $itens[$i]['preco'] * $itens[$i]['quantidade'];
        }

        echo "\n===== FORMA DE PAGAMENTO =====\n";
        echo "1 - Pix (5% de desconto)\n";
        echo "2 - Cartão (sem desconto)\n";
        echo "3 - Dinheiro (3% de desconto)\n";

        $pagamento = (int) readline("Escolha o pagamento: ");

        // Aplica o desconto conforme o pagamento
        $desconto = match ($pagamento) {
            1 => 0.05,
            2 => 0.00,
            3 => 0.03,
            default => null
        };

        if ($desconto === null) {
            echo "Forma de pagamento inválida!\n";
            continue;
        }

        $valorFinal = $total - ($total * $desconto);

        echo "\nCompra finalizada com sucesso!\n";
        echo "Total: R$ " . number_format($total, 2, ',', '.') . "\n";
        echo "Desconto: " . ($desconto * 100) . "%\n";
        echo "Valor final: R$ " . number_format($valorFinal, 2, ',', '.') . "\n";

        break;

    } elseif ($acao === "sair") {

        echo "Você saiu sem finalizar a compra.\n";
        break;

    } else {

        echo "Opção inválida! Tente novamente.\n";
        continue;
    }

} while ($opcao !== 4 && $opcao !== 0);

echo "\nObrigado por utilizar a Cantina SENAI!\n";
