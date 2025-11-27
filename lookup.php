<?php
header("Content-Type: application/json");
require_once "db.php";

// Allowed API Keys
$VALID_API_KEYS = [
    "api_7e4c92f1b3ac4e79a28d54fae6db2a16",
    "api_92bd40dfe87942f3a54d6c62f96e07b9",
    "api_0a4c39fe27d549ff8ab19eac51c0b234"
];

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["error" => "Only GET allowed"]);
    exit;
}

$hash = $_GET["hash"] ?? null;
$apiKey = $_GET["key"] ?? null;

// API key validation
if (!$apiKey) {
    http_response_code(401);
    echo json_encode(["error" => "Missing API key"]);
    exit;
}
if (!in_array($apiKey, $VALID_API_KEYS)) {
    http_response_code(403);
    echo json_encode(["error" => "Invalid API key"]);
    exit;
}

if (!$hash) {
    http_response_code(400);
    echo json_encode(["error" => "Missing hash parameter"]);
    exit;
}

// DB connection
$conn = dbConnect();

$stmt = $conn->prepare("SELECT phone_number FROM phone_numbers WHERE hash = ? LIMIT 1");
$stmt->bind_param("s", $hash);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    http_response_code(404);
    echo json_encode(["error" => "Hash not found"]);
    exit;
}

$row = $result->fetch_assoc();

echo json_encode([
    "status" => "success",
    "phone_number" => $row["phone_number"]
]);
?>
