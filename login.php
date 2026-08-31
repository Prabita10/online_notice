<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        echo "
        <script>
            alert('Please enter email and password.');
            window.location.href='login.html';
        </script>
        ";
        exit();
    }

    // Find user by email
    $stmt = $conn->prepare(
        "SELECT id, name, email, password_hash, role
         FROM users
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        // Check hashed password
        if (password_verify($password, $user["password_hash"])) {

            // Store user information in session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = strtolower($user["role"]);

            // Redirect according to role
            if ($_SESSION["role"] === "administrator" || $_SESSION["role"] === "admin") {

                header("Location: admin_dashboard.php");
                exit();

            } elseif ($_SESSION["role"] === "publisher") {

                header("Location: publisher_dashboard.php");
                exit();

            } elseif ($_SESSION["role"] === "viewer" || $_SESSION["role"] === "user") {

                header("Location: viewer_dashboard.php");
                exit();

            } else {

                echo "
                <script>
                    alert('Unknown user role.');
                    window.location.href='login.html';
                </script>
                ";
                exit();
            }

        } else {

            echo "
            <script>
                alert('Incorrect password.');
                window.location.href='login.html';
            </script>
            ";
            exit();
        }

    } else {

        echo "
        <script>
            alert('Email not found.');
            window.location.href='login.html';
        </script>
        ";
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>