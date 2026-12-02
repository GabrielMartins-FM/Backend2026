<?php
declare(strict_types=1);

// Solicita uma senha
$senha = readline("Digite uma senha: ");

// Gera o hash utilizando Argon2id
$hash = password_hash($senha, PASSWORD_ARGON2ID);

// Separa os blocos do hash
$partes = explode('$', $hash);

// Exibe as informações encontradas
echo "\n===== INSPETOR DE HASH =====\n";

echo "Algoritmo: " . $partes[1] . "\n";
echo "Versão: " . $partes[2] . "\n";
echo "Configurações: " . $partes[3] . "\n";
echo "Salt codificado: " . $partes[4] . "\n";
echo "Hash final: " . $partes[5] . "\n";

echo "\nHash completo: $hash\n";