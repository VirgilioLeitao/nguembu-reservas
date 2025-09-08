<?php
// Configurações da base de dados
$servername = "localhost";
$username = "seu_usuario";
$password = "sua_senha";
$dbname = "hotel_db";


// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Coletar dados do formulário
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['number'];
$rooms = $_POST['rooms'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];
$adults = $_POST['adults'];
$children = $_POST['childs'];

// Preparar e executar a query SQL
$sql = "INSERT INTO reservations (name, email, phone, rooms, check_in, check_out, adults, children)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssissii", $name, $email, $phone, $rooms, $check_in, $check_out, $adults, $children);

if ($stmt->execute()) {
    echo "<script>
            alert('Reserva realizada com sucesso!');
            window.location.href = 'index.html';
          </script>";
} else {
    echo "<script>
            alert('Erro ao realizar a reserva. Por favor, tente novamente.');
            window.location.href = 'index.html';
          </script>";
}

$stmt->close();
$conn->close();
?>