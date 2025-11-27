<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../../config/database.php';
include_once '../../models/Product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->id) &&
    !empty($data->nama) &&
    !empty($data->jumlah) &&
    !empty($data->harga) &&
    !empty($data->barcode)
) {
    $product->id = $data->id;
    $product->nama = $data->nama;
    $product->jumlah = $data->jumlah;
    $product->harga = $data->harga;
    $product->barcode = $data->barcode;
    $product->tanggal = $data->tanggal ?? date('Y-m-d');

    if($product->update()) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Product updated successfully.",
            "data" => [
                "id" => $product->id,
                "nama" => $product->nama,
                "jumlah" => $product->jumlah,
                "harga" => $product->harga,
                "barcode" => $product->barcode,
                "tanggal" => $product->tanggal
            ]
        ]);
    } else {
        http_response_code(503);
        echo json_encode([
            "success" => false,
            "message" => "Unable to update product."
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Unable to update product. Data is incomplete."
    ]);
}
?>