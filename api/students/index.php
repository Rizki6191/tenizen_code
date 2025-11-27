<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../../config/database.php';
include_once '../../models/Student.php';

$database = new Database();
$db = $database->getConnection();

$student = new Student($db);

$stmt = $student->read();
$num = $stmt->rowCount();

if($num > 0) {
    $students_arr = array();
    $students_arr["data"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $student_item = array(
            "nis" => $nis,
            "nama" => $nama,
            "gender" => $gender,
            "alamat" => $alamat,
            "tanggal_lahir" => $tanggal_lahir,
            "foto" => $foto
        );
        array_push($students_arr["data"], $student_item);
    }

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Students retrieved successfully.",
        "data" => $students_arr["data"]
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "success" => true,
        "message" => "No students found.",
        "data" => []
    ]);
}
?>