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
include_once '../../models/Product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);

$stmt = $product->read();
$num = $stmt->rowCount();

if($num > 0) {
    $products_arr = array();
    $products_arr["data"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $product_item = array(
            "id" => $id,
            "nama" => $nama,
            "jumlah" => $jumlah,
            "harga" => $harga,
            "barcode" => $barcode,
            "tanggal" => $tanggal
        );
        array_push($products_arr["data"], $product_item);
    }

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Products retrieved successfully.",
        "data" => $products_arr["data"]
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "success" => true,
        "message" => "No products found.",
        "data" => []
    ]);
}
?>