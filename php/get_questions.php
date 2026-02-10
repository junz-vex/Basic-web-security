<?php
require 'db_connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);

    $stmt = $conn->prepare("SELECT question1, question2, question3 FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $questions = [
            ['id' => 1, 'text' => $row['question1']],
            ['id' => 2, 'text' => $row['question2']],
            ['id' => 3, 'text' => $row['question3']],
        ];
        echo json_encode(['success' => true, 'questions' => $questions]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
}
?>
