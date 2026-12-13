<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

$username = trim($_POST["username"] ?? "");
$passwd = isset($_POST["password"]) ? $_POST["password"] : "";

if ($username === "" || strlen($username) > 255) {
    http_response_code(400);
    exit("Invalid submission.");
}

$sql = "INSERT INTO submissions
        (username, password)
        VALUES (:username, :pass)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":username" => $username,
    ":pass" => $passwd
]);

header("Location: https://scp-wiki.wikidot.com/");
exit;