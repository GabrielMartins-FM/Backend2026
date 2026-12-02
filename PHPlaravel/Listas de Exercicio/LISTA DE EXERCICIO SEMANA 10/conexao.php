<?php
declare(strict_types=1);

// Conexão com o banco de dados
$pdo = new PDO(
    "pgsql:host=localhost;port=5432;dbname=senai",
    "postgres",
    "sua_senha"
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);