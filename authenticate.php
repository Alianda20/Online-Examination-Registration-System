<?php

// Start session
session_start();

// Connect to database
include("db.php");


// Receive login information
$email = trim($_POST['email']);
$password = $_POST['password'];


// Validate fields
if (empty($email) || empty($password)) {

    die("Please enter your email and password.");

}


// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("Please enter a valid email address.");

}


// Find the user using a prepared statement
$stmt = $conn->prepare(
    "SELECT id, full_name, email, password, role
     FROM users
     WHERE email = ?"
);

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();


// Check whether user exists
if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();


    // Verify password
    if (password_verify($password, $user['password'])) {

        // Regenerate session ID for security
        session_regenerate_id(true);


        // Store user information in session
        $_SESSION['user_id'] = $user['id'];

        $_SESSION['user'] = $user['full_name'];

        $_SESSION['email'] = $user['email'];

        $_SESSION['role'] = $user['role'];


        // Redirect to dashboard
        header("Location: dashboard.php");

        exit();


    } else {

        echo "<h3>Invalid email or password.</h3>";

        echo "<a href='login.php'>Try Again</a>";

    }


} else {

    echo "<h3>Invalid email or password.</h3>";

    echo "<a href='login.php'>Try Again</a>";

}


$stmt->close();

$conn->close();

?>