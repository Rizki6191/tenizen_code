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
    !empty($data->id) &&
    !empty($data->name) &&
    !empty($data->email)
) {
    $user->id = $data->id;
    $user->name = $data->name;
    $user->email = $data->email;

    if($user->update()) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "User updated successfully.",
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
            "message" => "Unable to update user."
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Unable to update user. Data is incomplete."
    ]);
}
?>