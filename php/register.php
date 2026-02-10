<?php
header('Content-Type: application/json');
require 'db_connection.php';

if (isset($_SESSION['username'])) {
    header('Location: home.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_number = $_POST['id'];
    $email = $_POST['email'];
   
    $username = $_POST['username'];
    $first_name = $_POST['fname'];
    $middle_name = $_POST['mname'];
    $last_name = $_POST['lname'];
    $extension_name = $_POST['extend_name'];
    $birthday = $_POST['birthday'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $street_purok = $_POST['street_purok'];
    $barangay = $_POST['barangay'];
    $city_municipal = $_POST['city_municipal'];
    $province = $_POST['province'];
    $country = $_POST['country'];
    $zipcode = $_POST['zipcode'];

    // ✅ Security Questions
    $question1 = $_POST['question1'];
    $answer1 = $_POST['answer1'];
    $question2 = $_POST['question2'];
    $answer2 = $_POST['answer2'];
    $question3 = $_POST['question3'];
    $answer3 = $_POST['answer3'];

    // Check if user already exists
    $sql_check = "SELECT * FROM users WHERE id_number = ? OR email = ?  OR username = ?";
    $stmt = $conn->prepare($sql_check);
    $stmt->bind_param("sss", $id_number, $email,  $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $exist_user = $result->fetch_assoc();

    if ($result->num_rows > 0) {
        if ($exist_user['id_number'] == $id_number) {
            echo json_encode(['status' => 'error', 'message' => 'ID is already taken']);
        } elseif ($exist_user['email'] == $email) {
            echo json_encode(['status' => 'error', 'message' => 'Email is already in use']);
        } elseif ($exist_user['username'] == $username) {
            echo json_encode(['status' => 'error', 'message' => 'Username is already in use']);
        }
    } else {
        // ✅ Insert new user with security questions
        $sql_insert = "INSERT INTO users (
            id_number, email, age, username, first_name, middle_name, last_name, extension_name, 
            birthday, sex, password, street_purok, barangay, city_municipal, province, country, zipcode,
            question1, answer1, question2, answer2, question3, answer3
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param(
            "sssssssssssssssssssssss",
            $id_number, $email, $age, $username, $first_name, $middle_name, $last_name, 
            $extension_name, $birthday, $sex, $password, $street_purok, $barangay, 
            $city_municipal, $province, $country, $zipcode, $question1, $answer1, 
            $question2, $answer2, $question3, $answer3
        );
        

        if ($stmt_insert->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Your Account is Successfully Created']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'An error occurred during registration.']);
        }
    }

    $stmt->close();
    $conn->close();
}
?>
