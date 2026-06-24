<?php
// $RepName = $_POST['Name'];

// $conn = new mysqli($RepName);

// if ($conn->connect_error) {
//     die("Database connection failed: " . $conn->connect_error);
// }

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     // Get form data and sanitize it lightly
//     $user_input = $_POST['username'];

//     $stmt = $conn->prepare("INSERT INTO users (username) VALUES (?)");
//     $stmt->bind_param("s", $user_input);

//     if ($stmt->execute()) {
//         echo "Successfully saved to the database!";
//     } else {
//         echo "Error saving data: " . $stmt->error;
//     }

//     $stmt->close();
// }

// $conn->close();
///////////////////////////////////////////////////
    // $RepName = $_POST['RepName'];

    // $conn = new mysqli("localhost", "root", "", "formm");
    // if ($conn->connect_error) {
    //     die("Database connection failed: " . $conn->connect_error);
    // }
    // else {
        
    //     $stmt = $conn->prepare("INSERT INTO report(RepName) VALUES (?)");
    //     $stmt->bind_param("s", $RepName);
    //     $stmt->execute();
    //     echo "Successfully saved to the database!";
    //     $stmt->close();
    //     $conn->close();
    // }
/////////////////////////////////////////////////////////
$host = "localhost";
$db_user = "root"; 
$db_pass = ""; 
$db_name = "repform";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rep_name = $_POST['RepName'];

    $stmt = $conn->prepare("INSERT INTO report (Name) VALUES (?)");
    $stmt->bind_param("s", $rep_name);

    if ($stmt->execute()) {
        header("Location: FI-Instruction.html");
        exit(); 
    } else {
        echo "Error saving report: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>