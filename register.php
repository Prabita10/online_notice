<?php

require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Check empty fields
    if (empty($name) || empty($email) || empty($password)) {
        die("All fields are required.");
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    }

    // Check if email already exists
    $check = $conn->prepare(
        "SELECT id FROM users WHERE email = ?"
    );

    $check->bind_param("s", $email);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {

        echo "
        <script>
            alert('Email already registered!');
            window.location.href='register.html';
        </script>
        ";

        exit();
    }

    // Securely hash password
    $password_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Default role
    $role = "user";

    // Insert user
    $stmt = $conn->prepare(
        "INSERT INTO users
        (name, email, password_hash, role)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $name,
        $email,
        $password_hash,
        $role
    );

    if ($stmt->execute()) {

        echo "
        <script>
            alert('Registration successful! Please login.');
            window.location.href='login.html';
        </script>
        ";

    } else {

        echo "Registration failed: " . $stmt->error;

    }

    $stmt->close();
    $conn->close();
}

?>