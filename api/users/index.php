<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}
include_once '../../config/database.php';
include_once '../../models/User.php';
include_once '../../middleware/AuthMiddleware.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

// Verify token
$token = AuthMiddleware::getBearerToken();
$auth = AuthMiddleware::verifyToken($token);

if(!$auth) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Access denied. Invalid token."
    ]);
    exit;
}

$stmt = $user->read();
$num = $stmt->rowCount();

if($num > 0) {
    $users_arr = array();
    $users_arr["data"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $user_item = array(
            "id" => $id,
            "name" => $name,
            "email" => $email,
            "created_at" => $created_at
        );
        array_push($users_arr["data"], $user_item);
    }

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Users retrieved successfully.",
        "data" => $users_arr["data"]
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "success" => true,
        "message" => "No users found.",
        "data" => []
    ]);
}
?>