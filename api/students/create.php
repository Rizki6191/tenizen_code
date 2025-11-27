<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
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

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->nis) &&
    !empty($data->nama) &&
    !empty($data->gender) &&
    !empty($data->alamat) &&
    !empty($data->tanggal_lahir)
) {
    $student->nis = $data->nis;
    $student->nama = $data->nama;
    $student->gender = $data->gender;
    $student->alamat = $data->alamat;
    $student->tanggal_lahir = $data->tanggal_lahir;
    $student->foto = $data->foto ?? '';

    if($student->create()) {
        http_response_code(201);
        echo json_encode([
            "success" => true,
            "message" => "Student created successfully.",
            "data" => [
                "nis" => $student->nis,
                "nama" => $student->nama,
                "gender" => $student->gender,
                "alamat" => $student->alamat,
                "tanggal_lahir" => $student->tanggal_lahir,
                "foto" => $student->foto
            ]
        ]);
    } else {
        http_response_code(503);
        echo json_encode([
            "success" => false,
            "message" => "Unable to create student."
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Unable to create student. Data is incomplete."
    ]);
}
?>