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

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->name) &&
    !empty($data->email)
) {
    $user->name = $data->name;
    $user->email = $data->email;
    $user->password = "default123"; // Default password

    // Check if email exists
    if($user->emailExists()) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Email already exists."
        ]);
        return;
    }

    if($user->create()) {
        http_response_code(201);
        echo json_encode([
            "success" => true,
            "message" => "User created successfully.",
            "data" => [
                "id" => $user->id,
                "name" => $user->name,
                "email" => $user->email
            ]
        ]);
    } else {
        http_response_code(503);
        echo json_encode([
            "success" => false,
            "message" => "Unable to create user."
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Unable to create user. Data is incomplete."
    ]);
}
?>