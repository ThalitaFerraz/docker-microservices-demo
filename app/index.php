<?php

// Configuração de conexão com o banco de dados MySQL.
// O host "db" é o nome do serviço definido no docker-compose.
$host = "db";
$user = "root";
$pass = "root";
$dbname = "microservicesdb";

// Cria a conexão
$conn = new mysqli($host, $user, $pass, $dbname);

// Se ocorrer um erro, interrompe a execução e mostra a mensagem.
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Gera valores aleatórios para inserir no banco.
$valor_rand1 = rand(1, 999); // número aleatório
$valor_rand2 = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)); // texto aleatório
$host_name = gethostname(); // nome do container atual

// Monta a query de inserção
$sql = "INSERT INTO registros (codigo, nome, host) VALUES ('$valor_rand1', '$valor_rand2', '$host_name')";

// Executa a query e mostra o resultado na tela
if ($conn->query($sql) === TRUE) {
    echo "<h1>Registro inserido com sucesso!</h1>";
    echo "<p><strong>Container:</strong> $host_name</p>";
    echo "<p><strong>Código:</strong> $valor_rand1</p>";
    echo "<p><strong>Nome:</strong> $valor_rand2</p>";
} else {
    echo "Erro ao inserir: " . $conn->error;
}

// Fecha a conexão com o banco
$conn->close();
