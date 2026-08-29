<?php

// ======================================================
// CREATE ADMINISTRATOR ACCOUNT
// ======================================================
// This script can ONLY be executed from the command line.
// Do NOT access it through a web browser.
// ======================================================


if (php_sapi_name() !== 'cli') {

    die(
        "Access Denied. This script can only be run from the command line."
    );
}


require_once __DIR__ . "/db.php";


// ======================================================
// 1. GET ADMIN NAME
// ======================================================

echo "============================================\n";
echo " ONLINE EXAM REGISTRATION SYSTEM\n";
echo " ADMINISTRATOR ACCOUNT CREATION\n";
echo "============================================\n\n";


echo "Admin Full Name: ";

$full_name = trim(fgets(STDIN));


// ======================================================
// 2. GET ADMIN EMAIL
// ======================================================

echo "Admin Email Address: ";

$email = trim(fgets(STDIN));


// ======================================================
// 3. VALIDATE EMAIL
// ======================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die(
        "\nError: Please enter a valid email address.\n"
    );
}


// ======================================================
// 4. GET PASSWORD
// ======================================================

echo "Admin Password: ";

$password = trim(fgets(STDIN));


// ======================================================
// 5. GET PASSWORD CONFIRMATION
// ======================================================

echo "Confirm Password: ";

$confirm_password = trim(fgets(STDIN));


// ======================================================
// 6. VALIDATE PASSWORD
// ======================================================

if (strlen($password) < 6) {

    die(
        "\nError: Password must be at least 6 characters long.\n"
    );
}


if ($password !== $confirm_password) {

    die(
        "\nError: Passwords do not match.\n"
    );
}


// ======================================================
// 7. CHECK IF EMAIL ALREADY EXISTS
// ======================================================

$stmt = $conn->prepare(
    "SELECT id, role
     FROM users
     WHERE email = ?"
);

$stmt->bind_param(
    "s",
    $email
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows > 0) {

    $existing_user = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    if ($existing_user['role'] === 'admin') {

        die(
            "\nError: An administrator with this email already exists.\n"
        );

    } else {

        die(
            "\nError: This email is already registered as a student.\n"
        );
    }
}


$stmt->close();


// ======================================================
// 8. HASH PASSWORD
// ======================================================

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// ======================================================
// 9. ADMIN ROLE
// ======================================================

$role = "admin";


// ======================================================
// 10. INSERT ADMIN
// ======================================================

$stmt = $conn->prepare(
    "INSERT INTO users
    (full_name, email, password, role)
    VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $full_name,
    $email,
    $hashed_password,
    $role
);


// ======================================================
// 11. SAVE ADMIN
// ======================================================

if ($stmt->execute()) {

    echo "\n============================================\n";
    echo "ADMIN ACCOUNT CREATED SUCCESSFULLY!\n";
    echo "============================================\n";
    echo "Name:  " . $full_name . "\n";
    echo "Email: " . $email . "\n";
    echo "Role:  admin\n";
    echo "============================================\n";

} else {

    echo "\nError creating administrator: ";
    echo $stmt->error . "\n";
}


$stmt->close();

$conn->close();

?>