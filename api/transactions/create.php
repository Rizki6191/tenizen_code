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
include_once '../../models/Transaction.php';
include_once '../../models/Product.php';

$database = new Database();
$db = $database->getConnection();

$transaction = new Transaction($db);
$product = new Product($db);

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->id_product) &&
    !empty($data->jumlah_beli) &&
    !empty($data->bayar)
) {
    // Get product price first
    $product->id = $data->id_product;
    if($product->readOne()) {
        $total = $product->harga * $data->jumlah_beli;
        $kembalian = $data->bayar - $total;
        
        if($kembalian < 0) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Payment amount is insufficient."
            ]);
            return;
        }

        $transaction->id_product = $data->id_product;
        $transaction->jumlah_beli = $data->jumlah_beli;
        $transaction->total = $total;
        $transaction->bayar = $data->bayar;
        $transaction->kembalian = $kembalian;
        $transaction->tanggal_transaksi = $data->tanggal_transaksi ?? date('Y-m-d H:i:s');

        if($transaction->create()) {
            http_response_code(201);
            echo json_encode([
                "success" => true,
                "message" => "Transaction created successfully.",
                "data" => [
                    "id" => $transaction->id,
                    "id_product" => $transaction->id_product,
                    "jumlah_beli" => $transaction->jumlah_beli,
                    "total" => $transaction->total,
                    "bayar" => $transaction->bayar,
                    "kembalian" => $transaction->kembalian,
                    "tanggal_transaksi" => $transaction->tanggal_transaksi
                ]
            ]);
        } else {
            http_response_code(503);
            echo json_encode([
                "success" => false,
                "message" => "Unable to create transaction."
            ]);
        }
    } else {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Product not found."
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Unable to create transaction. Data is incomplete."
    ]);
}
?>