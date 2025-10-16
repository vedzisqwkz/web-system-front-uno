<?php
session_start();
require 'connections.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>
                alert('Email already registered!');
                window.location='index.php';
              </script>";
        exit;
    }

    // Insert new user
    $query = "INSERT INTO users (full_name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('✅ Account created successfully! Please log in.');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error creating account. Please try again.');
                window.location='index.php';
              </script>";
    }
}
?>
