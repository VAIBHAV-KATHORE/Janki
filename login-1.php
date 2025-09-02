<?php
include 'connection.php';

// Default values for the username and password
$username = 'kathorevaibhav';
$password = 'vaibhav5791';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    $user_input = $conn->real_escape_string(string: $_POST['username']);
    $pass_input = $conn->real_escape_string(string: $_POST['password']);

    // Check if the provided username and password match the default values
    if ($user_input == $username && $pass_input == $password) {
        // Start a session and store the username and password
        session_start();
        $_SESSION['username'] = $user_input;
        $_SESSION['password'] = $pass_input;

        // Redirect to dashboard
        header(header: "Location: crud_html/dashboard.php");
        exit();
    } else {
        // If the credentials don't match, display an error message
        $error = "Invalid username or password.";
    }
}


$conn->close();
