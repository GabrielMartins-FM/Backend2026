<?php
declare(strict_types=1);

session_start();

// Verifica o nível de permissão do usuário
function verificarPermissao(string $perfilMinimo): void
{
    $niveis = [
        'OPERADOR' => 1,
        'ADMIN' => 2
    ];

    $perfil = $_SESSION['perfil'] ?? '';

    if (
        !isset($niveis[$perfil]) ||
        !isset($niveis[$perfilMinimo]) ||
        $niveis[$perfil] < $niveis[$perfilMinimo]
    ) {
        http_response_code(403);

        echo "<h2>Permissão negada!</h2>";
        echo "<p>Você não tem autorização para acessar esta página.</p>";

        exit;
    }
}

// Simula um usuário OPERADOR
$_SESSION['perfil'] = 'OPERADOR';

// Verifica se pode acessar a página
verificarPermissao('ADMIN');

echo "Acesso autorizado!";