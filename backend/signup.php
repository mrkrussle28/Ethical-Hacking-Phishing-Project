<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

$displayName = trim($_POST["display_name"] ?? "");
$language = $_POST["preferred_language"] ?? "";
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";
$allowedLanguages = ["en", "es", "fr", "de", "pl", "ru"];

if (
    $displayName === "" ||
    strlen($displayName) > 255 ||
    !in_array($language, $allowedLanguages, true) ||
    $password === "" ||
    $password !== $confirmPassword
) {
    http_response_code(400);
    exit("Invalid submission.");
}

try {
    $sql = "INSERT INTO signup_events
            (display_name, preferred_language, password)
            VALUES (:display_name, :language, :password)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":display_name" => $displayName,
        ":language" => $language,
        ":password" => $password
    ]);

    header("Location: https://scp-wiki.wikidot.com/");
    exit;

} catch (PDOException $e) {
    http_response_code(500);
    exit("Unable to process simulation event.");
}