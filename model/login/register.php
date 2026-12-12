<?php
// model/login/register.php
require_once('../../inc/config/constants.php');
require_once('../../inc/config/db.php');

// Only process when form is submitted
if (isset($_POST['registerFullName'], $_POST['registerUsername'], $_POST['registerPassword1'], $_POST['registerPassword2'])) {
    $fullName   = trim($_POST['registerFullName']);
    $username   = trim($_POST['registerUsername']);
    $pass1      = $_POST['registerPassword1'];
    $pass2      = $_POST['registerPassword2'];

    // Validate inputs
    if ($fullName === '') {
        echo '<div class="alert alert-danger">'
           . '<button type="button" class="close" data-dismiss="alert">&times;</button>'
           . 'Please enter your name.</div>';
        exit();
    }
    if ($username === '') {
        echo '<div class="alert alert-danger">'
           . '<button type="button" class="close" data-dismiss="alert">&times;</button>'
           . 'Please enter a username (email).</div>';
        exit();
    }
    // Email format check
    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
        echo '<div class="alert alert-danger">'
           . '<button type="button" class="close" data-dismiss="alert">&times;</button>'
           . 'Please enter a valid email address.</div>';
        exit();
    }
    if ($pass1 === '' || $pass2 === '') {
        echo '<div class="alert alert-danger">'
           . '<button type="button" class="close" data-dismiss="alert">&times;</button>'
           . 'Please enter and confirm your password.</div>';
        exit();
    }
    if ($pass1 !== $pass2) {
        echo '<div class="alert alert-danger">'
           . '<button type="button" class="close" data-dismiss="alert">&times;</button>'
           . 'Passwords do not match.</div>';
        exit();
    }
    if (strlen($pass1) < 6) {
        echo '<div class="alert alert-danger">'
           . '<button type="button" class="close" data-dismiss="alert">&times;</button>'
           . 'Password must be at least 6 characters long.</div>';
        exit();
    }

    // Check username availability
    $sql = 'SELECT COUNT(*) FROM user WHERE username = :username';
    $stmt = $conn->prepare($sql);
    $stmt->execute(['username' => $username]);
    if ($stmt->fetchColumn() > 0) {
        echo '<div class="alert alert-danger">'
           . '<button type="button" class="close" data-dismiss="alert">&times;</button>'
           . 'Username already taken. Please choose another.</div>';
        exit();
    }

    // All validations passed; proceed to insert
    $hashedPassword = md5($pass1);
    $insertSql = 'INSERT INTO user (fullName, username, password) VALUES (:fullName, :username, :password)';
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->execute([
        'fullName' => $fullName,
        'username' => $username,
        'password' => $hashedPassword
    ]);

    echo '<div class="alert alert-success">'
       . '<button type="button" class="close" data-dismiss="alert">&times;</button>'
       . 'Registration successful! You can now log in.</div>';
    exit();
}