<?php
// verify_answer.php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'db_connection.php';

$response = [];

try {
    $username = trim($_POST['username'] ?? '');
    $qid = intval($_POST['qid'] ?? 0);
    $answer = strtolower(trim($_POST['answer'] ?? ''));

    if (empty($username) || empty($qid) || empty($answer)) {
        throw new Exception('All fields are required');
    }

    // Based on your register.php, you have answer1, answer2, answer3 columns
    $stmt = $conn->prepare("SELECT answer1, answer2, answer3 FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $correct = false;
        
        // Compare answers (case-insensitive)
        if ($qid === 1 && strtolower(trim($row['answer1'])) === $answer) {
            $correct = true;
        } elseif ($qid === 2 && strtolower(trim($row['answer2'])) === $answer) {
            $correct = true;
        } elseif ($qid === 3 && strtolower(trim($row['answer3'])) === $answer) {
            $correct = true;
        }

        if ($correct) {
            $response = ['success' => true, 'message' => 'Answer verified'];
        } else {
            $response = ['success' => false, 'message' => 'Incorrect answer'];
        }
    } else {
        $response = ['success' => false, 'message' => 'User not found'];
    }

} catch (Exception $e) {
    $response = ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
}

echo json_encode($response);
?>