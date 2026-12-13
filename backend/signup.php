<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

$displayName     = trim($_POST["display_name"] ?? "");
$email           = trim($_POST["email"] ?? "");
$language        = $_POST["preferred_language"] ?? "en";
$password        = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";
$allowedLanguages = ["en", "es", "fr", "de", "pl", "ru"];

// Validate Display Name
if (strlen($displayName) < 3 || strlen($displayName) > 30 || !preg_match('/^[a-zA-Z0-9_-]+$/', $displayName)) {
    http_response_code(400);
    exit("Invalid display name.");
}

// Validate Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit("Invalid email address.");
}

// Validate Language against allowlist
if (!in_array($language, $allowedLanguages, true)) {
    http_response_code(400);
    exit("Invalid language selection.");
}

// Validate Password
if (strlen($password) < 8 || $password !== $confirmPassword) {
    http_response_code(400);
    exit("Password must be at least 8 characters and match confirmation.");
}


try {
    // Ensure your signup_events table includes an `email` column
    $sql = "INSERT INTO signup_events
            (display_name, email, preferred_language, password)
            VALUES (:display_name, :email, :language, :password)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":display_name" => $displayName,
        ":email"        => $email,
        ":language"     => $language,
        ":password"     => $password
    ]);

    header("Location: https://scp-wiki.wikidot.com/");
    exit;

} catch (PDOException $e) {
    http_response_code(500);
    exit("Unable to process simulation event.");
}