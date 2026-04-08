<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('signup.html');
}

$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$mobile = trim($_POST['mobile'] ?? '');
$courseId = (int) ($_POST['course_id'] ?? 0);

if ($firstName === '' || $lastName === '' || $email === '' || $password === '' || $mobile === '' || $courseId <= 0) {
    echo '<p>All fields are required. Please go back and fill in all details.</p>';
    exit;
}

if (getStudentByEmail($email)) {
    echo '<p>This email is already registered. Please use a different email or login.</p>';
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = db()->prepare(
    'INSERT INTO students (first_name, last_name, email, password_hash, mobile, course_id, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())'
);
$stmt->execute([$firstName, $lastName, $email, $passwordHash, $mobile, $courseId]);
redirect('login.html');
