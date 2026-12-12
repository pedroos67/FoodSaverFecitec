<?php
//conexão com o banco (PDO)
//os dados de acesso ficam em conexao_config.php, que NÃO vai para o GitHub (.gitignore).
//para rodar: copie conexao_config.example.php para conexao_config.php e preencha.

$configArquivo = __DIR__ . '/conexao_config.php';
if (!file_exists($configArquivo)) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'sucesso'  => false,
        'mensagem' => 'Configuração do banco ausente (api/conexao_config.php).',
    ]);
    exit;
}
require $configArquivo;

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$banco};charset=utf8",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE=> PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'sucesso'  => false,
        'mensagem' => 'Erro na conexão com o banco de dados.',
    ]);
    exit;
}
