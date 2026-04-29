<?php
require 'config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'save_cart') {
    $cart = json_decode($_POST['cart'], true);
    $_SESSION['cart'] = $cart;
    echo json_encode(['status' => 'ok']);
    exit;
}

if ($action === 'checkout') {
    $cart = json_decode($_POST['cart'], true);
    $cashier = $_POST['cashier'];
    
    if (empty($cart)) {
        echo json_encode(['status' => 'error', 'message' => 'Keranjang kosong']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Hitung Total
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['qty']);
        }

        // 2. Insert Transaksi (Header)
        $stmt = $pdo->prepare("INSERT INTO transactions (cashier_name, total_amount) VALUES (?, ?)");
        $stmt->execute([$cashier, $total]);
        $transaction_id = $pdo->lastInsertId();

        // 3. Insert Detail Transaksi
        $stmtItem = $pdo->prepare("INSERT INTO transaction_items (transaction_id, product_id, product_name, qty, subtotal) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($cart as $item) {
            $stmtItem->execute([
                $transaction_id, 
                $item['id'], 
                $item['name'], 
                $item['qty'], 
                ($item['price'] * $item['qty'])
            ]);
        }

        $pdo->commit();
        $_SESSION['cart'] = []; // Kosongkan keranjang
        echo json_encode(['status' => 'success', 'transaction_id' => $transaction_id]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>