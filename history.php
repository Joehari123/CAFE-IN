<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2 class="mb-4">Riwayat Transaksi</h2>
        <a href="index.php" class="btn btn-primary mb-3">Kembali ke Kasir</a>
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        // Ambil detail item
                        $detailStmt = $pdo->prepare("SELECT product_name, qty, subtotal FROM transaction_items WHERE transaction_id = ?");
                        $detailStmt->execute([$row['id']]);
                        $details = $detailStmt->fetchAll(PDO::FETCH_COLUMN);
                        
                        echo "<tr>";
                        echo "<td>#{$row['id']}</td>";
                        echo "<td>{$row['transaction_date']}</td>";
                        echo "<td>{$row['cashier_name']}</td>";
                        echo "<td>Rp ".number_format($row['total_amount'], 0, ',', '.')."</td>";
                        echo "<td>";
                        foreach($details as $d) {
                            echo "<small>{$d}</small><br>";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>