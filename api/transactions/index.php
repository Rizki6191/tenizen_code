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
include_once '../../models/Transaction.php';

$database = new Database();
$db = $database->getConnection();

$transaction = new Transaction($db);

$stmt = $transaction->read();
$num = $stmt->rowCount();

if($num > 0) {
    $transactions_arr = array();
    $transactions_arr["data"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $transaction_item = array(
            "id" => $id,
            "id_product" => $id_product,
            "product_name" => $product_name,
            "jumlah_beli" => $jumlah_beli,
            "total" => $total,
            "bayar" => $bayar,
            "kembalian" => $kembalian,
            "tanggal_transaksi" => $tanggal_transaksi
        );
        array_push($transactions_arr["data"], $transaction_item);
    }

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Transactions retrieved successfully.",
        "data" => $transactions_arr["data"]
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "success" => true,
        "message" => "No transactions found.",
        "data" => []
    ]);
}
?>